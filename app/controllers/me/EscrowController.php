<?php

namespace app\controllers\me;

use core\Controller;
use core\Request;
use core\Response;
use core\Application;
use core\Auth;
use app\models\EscrowTransaction;
use app\models\Listing;
use app\models\Wallet;
use app\models\UserPayment;
use app\models\Notification;

class EscrowController extends Controller
{
    public string $layout = 'me';

    public function __construct()
    {
        if (Auth::isGuest() || Auth::type() !== 'user') {
            Application::$app->response->redirect('/auth/signin');
        }
    }

    public function index()
    {
        $transactions = EscrowTransaction::getAll(['user_id' => Auth::user()->id]);
        
        // Sort by created_at DESC
        usort($transactions, function($a, $b) {
            return $b->created_at <=> $a->created_at;
        });

        return $this->render('me/escrow/index', [
            'transactions' => $transactions
        ]);
    }

    public function pay(Request $request)
    {
        $response = Application::$app->response;
        $listingUuid = $request->getBody()['listing_uuid'] ?? null;
        $listing = Listing::findOne(['uuid' => $listingUuid]);

        if (!$listing) {
            Application::$app->session->setFlash('error', 'Listing not found.');
            return $response->redirect('/me/listings');
        }

        $userId = Auth::user()->id;
        $amount = 3000.00; // Fixed inspection fee for MVP

        // Check if already paid for this listing
        $exists = EscrowTransaction::findOne([
            'user_id' => $userId,
            'listing_id' => $listing->id,
            'status' => ['held', 'released', 'disputed']
        ]);

        if ($exists) {
            Application::$app->session->setFlash('info', 'You have already paid an inspection fee for this listing.');
            return $response->redirect('/me/escrow');
        }

        $wallet = Wallet::getForOwner('user', $userId);
        if ($wallet->balance < $amount) {
            Application::$app->session->setFlash('error', 'Insufficient wallet balance. Please fund your wallet.');
            return $response->redirect('/me/wallet/fund');
        }

        // Process payment
        $reference = 'ESC-' . strtoupper(bin2hex(random_bytes(4)));
        if (UserPayment::payViaWallet($userId, 'escrow_inspection', $amount, "Inspection Fee for {$listing->title}", $reference)) {
            $escrow = new EscrowTransaction();
            $escrow->user_id = $userId;
            $escrow->agent_id = $listing->agent_id;
            $escrow->listing_id = $listing->id;
            $escrow->amount = $amount;
            $escrow->commission_rate = 3.00;
            $escrow->commission_amount = $amount * 0.03;
            $escrow->net_amount = $amount - $escrow->commission_amount;
            $escrow->status = 'held';
            $escrow->payment_reference = $reference;
            $escrow->save();

            // Notify Agent
            Notification::notify('agent', $listing->agent_id, 'New Escrow Payment', "A student has paid an inspection fee for your listing: {$listing->title}. Funds are held in escrow.", 'escrow', $escrow->id);

            Application::$app->session->setFlash('success', 'Inspection fee paid successfully. Funds are now held in escrow.');
            return $response->redirect('/me/escrow');
        }

        Application::$app->session->setFlash('error', 'Payment failed. Please try again.');
        return $response->redirect('/me/listings/view/' . $listingUuid);
    }

    public function release(Request $request)
    {
        $response = Application::$app->response;
        $uuid = $request->getBody()['uuid'] ?? null;
        $escrow = EscrowTransaction::findOne(['uuid' => $uuid, 'user_id' => Auth::user()->id]);

        if (!$escrow || $escrow->status !== 'held') {
            Application::$app->session->setFlash('error', 'Invalid escrow transaction.');
            return $response->redirect('/me/escrow');
        }

        $escrow->status = 'released';
        if ($escrow->save()) {
            // Credit Agent Wallet with Net Amount (after commission)
            $agentWallet = Wallet::getForOwner('agent', $escrow->agent_id);
            $agentWallet->credit($escrow->net_amount, 'escrow_release', $escrow->payment_reference, "Inspection Fee released for {$escrow->getListing()->title} (after 3% commission)");

            // Notify Agent
            Notification::notify('agent', $escrow->agent_id, 'Funds Released', "Inspection fee for {$escrow->getListing()->title} has been released to your wallet.", 'escrow', $escrow->id);

            Application::$app->session->setFlash('success', 'Funds released to the agent successfully.');
        }

        return $response->redirect('/me/escrow');
    }

    public function dispute(Request $request)
    {
        $response = Application::$app->response;
        $uuid = $request->getBody()['uuid'] ?? null;
        $escrow = EscrowTransaction::findOne(['uuid' => $uuid, 'user_id' => Auth::user()->id]);

        if (!$escrow || $escrow->status !== 'held') {
            Application::$app->session->setFlash('error', 'Invalid escrow transaction.');
            return $response->redirect('/me/escrow');
        }

        $escrow->status = 'disputed';
        if ($escrow->save()) {
            // Notify Agent
            Notification::notify('agent', $escrow->agent_id, 'Escrow Disputed', "A student has raised a dispute for the inspection fee of {$escrow->getListing()->title}.", 'escrow', $escrow->id);
            
            Application::$app->session->setFlash('warning', 'Dispute raised. Our support team will investigate.');
        }

        return $response->redirect('/me/escrow');
    }

    public function schedule(Request $request)
    {
        $response = Application::$app->response;
        $uuid = $request->getBody()['uuid'] ?? null;
        $date = $request->getBody()['inspection_date'] ?? null;
        $time = $request->getBody()['inspection_time'] ?? null;

        $escrow = EscrowTransaction::findOne(['uuid' => $uuid, 'user_id' => Auth::user()->id]);

        if (!$escrow || !in_array($escrow->status, ['held', 'pending'])) {
            Application::$app->session->setFlash('error', 'Invalid escrow transaction.');
            return $response->redirect('/me/escrow');
        }

        if (!$date || !$time) {
            Application::$app->session->setFlash('error', 'Please provide both date and time for the inspection.');
            return $response->redirect('/me/escrow');
        }

        $escrow->inspection_date = $date;
        $escrow->inspection_time = $time;
        $escrow->inspection_status = 'scheduled';
        
        if ($escrow->save()) {
            // Notify Agent
            Notification::notify('agent', $escrow->agent_id, 'Inspection Scheduled', "A student has scheduled an inspection for {$escrow->getListing()->title} on {$date} at {$time}.", 'escrow', $escrow->id);
            
            Application::$app->session->setFlash('success', 'Inspection scheduled successfully.');
        }

        return $response->redirect('/me/escrow');
    }
}
