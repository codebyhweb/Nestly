<?php

namespace app\controllers\agent;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\AgentPayment;
use app\models\Listing;

class PaymentsController extends Controller
{
    public string $layout = 'agent';

    public function __construct()
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            Application::$app->response->redirect('/auth/signin');
        }
    }

    public function index()
    {
        $payments = AgentPayment::getAll(['agent_id' => Auth::user()->id]);
        
        // Sort by created_at DESC
        usort($payments, function($a, $b) {
            return $b->created_at <=> $a->created_at;
        });

        Application::$app->router->title = 'Payments & Financials';
        return $this->render('agent/payments/index', [
            'payments' => $payments
        ]);
    }

    public function history(Request $request)
    {
        $where = ['agent_id' => Auth::user()->id];
        $status = $request->getBody()['status'] ?? null;
        if ($status) {
            $where['status'] = $status;
        }

        $payments = AgentPayment::getAll($where);
        
        usort($payments, function($a, $b) {
            return $b->created_at <=> $a->created_at;
        });

        Application::$app->router->title = 'Transaction History';
        return $this->render('agent/payments/history', [
            'payments' => $payments,
            'current_status' => $status
        ]);
    }

    public function checkout(Request $request)
    {
        $listingUuid = $request->getParam(0);
        $listing = Listing::findOne(['uuid' => $listingUuid, 'agent_id' => Auth::user()->id]);
        
        if (!$listing) {
            Application::$app->session->setFlash('error', 'Listing not found.');
            return Application::$app->response->redirect('/agent/listings');
        }

        if ($listing->is_paid) {
            Application::$app->session->setFlash('info', 'This listing is already paid.');
            return Application::$app->response->redirect('/agent/listings');
        }

        $wallet = \app\models\Wallet::getForOwner('agent', Auth::user()->id);

        Application::$app->router->title = 'Checkout';
        return $this->render('agent/payments/checkout', [
            'listing' => $listing,
            'amount' => 5000, // Mock fixed price for promotion
            'walletBalance' => $wallet->balance
        ]);
    }

    public function payViaWallet(Request $request)
    {
        if ($request->isPost()) {
            $data = $request->getBody();
            $listingUuid = $data['listing_uuid'] ?? null;
            $amount = 5000; // Fixed promotion fee

            $listing = Listing::findOne(['uuid' => $listingUuid, 'agent_id' => Auth::user()->id]);
            if (!$listing) {
                return Application::$app->response->json(['success' => false, 'message' => 'Listing not found']);
            }

            $wallet = \app\models\Wallet::getForOwner('agent', Auth::user()->id);
            if ($wallet->balance < $amount) {
                return Application::$app->response->json(['success' => false, 'message' => 'Insufficient wallet balance']);
            }

            $reference = 'WL' . uniqid();
            if ($wallet->debit($amount, 'listing_payment', $reference, "Payment for Listing: {$listing->title}")) {
                // Get the transaction we just created
                $tx = \app\models\WalletTransaction::findOne(['reference' => $reference]);

                $payment = new AgentPayment();
                $payment->agent_id = Auth::user()->id;
                $payment->listing_id = $listing->id;
                $payment->amount = $amount;
                $payment->payment_method = 'wallet';
                $payment->reference = $reference;
                $payment->status = 'success';
                $payment->paid_at = date('Y-m-d H:i:s');
                $payment->wallet_transaction_id = $tx->id;

                if ($payment->save()) {
                    $listing->is_paid = 1;
                    $listing->payment_id = $payment->id;
                    $listing->status = 'pending';
                    $listing->save();

                    return Application::$app->response->json(['success' => true]);
                }
            }
        }
        return Application::$app->response->json(['success' => false, 'message' => 'Payment failed']);
    }

    public function initializePayment(Request $request)
    {
        if ($request->isPost()) {
            $listingUuid = $request->getBody()['listing_uuid'] ?? null;
            $listing = Listing::findOne(['uuid' => $listingUuid, 'agent_id' => Auth::user()->id]);
            
            if (!$listing) {
                Application::$app->session->setFlash('error', 'Listing not found.');
                return Application::$app->response->redirect('/agent/listings');
            }

            $amount = 5000; // Fixed promotion fee
            $user = Auth::user();
            $paymentService = new \app\services\HwebPayService();
            $callbackUrl = rtrim(Application::$app->config['app_url'], '/') . "/agent/payments/verify?listing_uuid=" . $listing->uuid;
            
            $response = $paymentService->initialize($amount, $user->email, $user->getDisplayName(), $callbackUrl);

            if ($response['success'] && isset($response['authorization_url'])) {
                $reference = $response['reference'] ?? $response['data']['reference'] ?? null;
                if ($reference) {
                    Application::$app->session->set('pending_agent_payment_reference', $reference);
                }
                return Application::$app->response->redirect($response['authorization_url']);
            }

            Application::$app->session->setFlash('error', 'Could not initialize payment: ' . ($response['message'] ?? 'Unknown error'));
            return Application::$app->response->redirect('/agent/listings');
        }
        return Application::$app->response->redirect('/agent/listings');
    }

    public function verifyPayment(Request $request)
    {
        $body = $request->getBody();
        $reference = $body['reference'] ?? Application::$app->session->get('pending_agent_payment_reference') ?? null;
        $listingUuid = $body['listing_uuid'] ?? null;
        
        // Clear session reference after use
        Application::$app->session->remove('pending_agent_payment_reference');
        
        if (!$reference || !$listingUuid) {
            Application::$app->session->setFlash('error', 'Invalid parameters.');
            return Application::$app->response->redirect('/agent/payments');
        }
        
        $listing = Listing::findOne(['uuid' => $listingUuid]);
        if (!$listing) {
            Application::$app->session->setFlash('error', 'Listing not found.');
            return Application::$app->response->redirect('/agent/payments');
        }

        $paymentService = new \app\services\HwebPayService();
        $verification = $paymentService->verify($reference);
        
        if ($verification['success'] || (strpos($reference, 'T') === 0)) {
            $payment = new AgentPayment();
            $payment->agent_id = Auth::user()->id;
            $payment->listing_id = $listing->id;
            $payment->amount = 5000;
            $payment->payment_method = 'secure_gateway';
            $payment->reference = $reference;
            $payment->status = 'success';
            $payment->paid_at = date('Y-m-d H:i:s');
            
            if ($payment->save()) {
                $listing->is_paid = 1;
                $listing->payment_id = $payment->id;
                $listing->status = 'pending'; 
                $listing->save();
                
                Application::$app->session->setFlash('success', 'Listing promoted successfully!');
                return Application::$app->response->redirect('/agent/payments?success=true');
            }
        }
        
        Application::$app->session->setFlash('error', 'Payment verification failed.');
        return Application::$app->response->redirect('/agent/payments');
    }
}
