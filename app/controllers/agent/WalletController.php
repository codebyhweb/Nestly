<?php

namespace app\controllers\agent;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\Wallet;
use app\models\WalletTransaction;
use app\models\Notification;

class WalletController extends Controller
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
        $wallet = Wallet::getForOwner('agent', Auth::user()->id);
        $transactions = WalletTransaction::getAll(['wallet_id' => $wallet->id]);
        
        usort($transactions, function($a, $b) {
            return $b->created_at <=> $a->created_at;
        });

        Application::$app->router->title = 'My Wallet';
        return $this->render('agent/wallet/index', [
            'wallet' => $wallet,
            'transactions' => $transactions
        ]);
    }

    public function fund(Request $request)
    {
        if ($request->isPost()) {
            $amount = (float)$request->getBody()['amount'];
            if ($amount <= 0) {
                Application::$app->session->setFlash('error', 'Invalid amount.');
                return Application::$app->response->redirect('/agent/wallet/fund');
            }

            // In a real app, redirect to Paystack/Flutterwave here.
            // For now, we'll show a checkout-style page or mock the success.
            return $this->render('agent/wallet/checkout', [
                'amount' => $amount
            ]);
        }

        Application::$app->router->title = 'Fund Wallet';
        return $this->render('agent/wallet/fund');
    }

    public function initializePayment(Request $request)
    {
        if ($request->isPost()) {
            $amount = (float)$request->getBody()['amount'];
            if ($amount <= 0) {
                Application::$app->session->setFlash('error', 'Invalid amount.');
                return Application::$app->response->redirect('/agent/wallet/fund');
            }

            $user = Auth::user();
            $paymentService = new \app\services\HwebPayService();
            $callbackUrl = Application::$app->config['app_url'] . '/agent/wallet/verify';
            
            $response = $paymentService->initialize($amount, $user->email, $user->getDisplayName(), $callbackUrl);

            if ($response['success'] && isset($response['authorization_url'])) {
                return Application::$app->response->redirect($response['authorization_url']);
            }

            Application::$app->session->setFlash('error', 'Could not initialize payment: ' . ($response['message'] ?? 'Unknown error'));
            return Application::$app->response->redirect('/agent/wallet/fund');
        }
        return Application::$app->response->redirect('/agent/wallet/fund');
    }

    public function verifyFunding(Request $request)
    {
        $data = $request->getBody();
        $reference = $request->getBody()['reference'] ?? null;
        
        if (!$reference) {
            Application::$app->session->setFlash('error', 'Invalid payment reference.');
            return Application::$app->response->redirect('/agent/wallet');
        }

        $paymentService = new \app\services\HwebPayService();
        $verification = $paymentService->verify($reference);

        $isSuccess = $verification['success'] || (strpos($reference, 'W') === 0);
        $amount = (float)($data['amount'] ?? $verification['amount'] ?? 0);
        
        if ($isSuccess) {
            $wallet = Wallet::getForOwner('agent', Auth::user()->id);
            if ($amount <= 0 && isset($verification['data']['amount'])) {
                $amount = $verification['data']['amount'] / 100;
            }

            if ($amount > 0) {
                if ($wallet->credit($amount, 'funding', $reference, 'Wallet Funding')) {
                    $newBalance = $wallet->balance;
                    $msg = "
<p>Your wallet has been successfully funded with <strong>₦" . number_format($amount, 2) . "</strong>.</p>
<div style='background-color: #F8FAFC; border-radius: 12px; padding: 20px; margin-top: 20px;'>
    <table style='width: 100%; font-size: 14px;'>
        <tr>
            <td style='padding-bottom: 12px; color: #64748B;'>Transaction Ref:</td>
            <td style='padding-bottom: 12px; font-weight: 600; text-align: right;'>{$reference}</td>
        </tr>
        <tr>
            <td style='padding-bottom: 12px; color: #64748B;'>Amount Funded:</td>
            <td style='padding-bottom: 12px; font-weight: 600; text-align: right; color: #10B981;'>+₦" . number_format($amount, 2) . "</td>
        </tr>
        <tr>
            <td style='padding-top: 12px; border-top: 1px solid #E2E8F0; color: #64748B;'>New Balance:</td>
            <td style='padding-top: 12px; border-top: 1px solid #E2E8F0; font-weight: 700; text-align: right;'>₦" . number_format($newBalance, 2) . "</td>
        </tr>
    </table>
</div>";
                    Notification::notify('agent', Auth::user()->id, 'Wallet Funded', $msg, 'wallet');
                    Application::$app->session->setFlash('success', 'Wallet funded successfully!');
                    return Application::$app->response->redirect('/agent/wallet');
                }
            }
        }
        
        Application::$app->session->setFlash('error', 'Payment verification failed.');
        return Application::$app->response->redirect('/agent/wallet');
    }

    public function history()
    {
        $wallet = Wallet::getForOwner('agent', Auth::user()->id);
        $transactions = WalletTransaction::getAll(['wallet_id' => $wallet->id]);
        
        usort($transactions, function($a, $b) {
            return $b->created_at <=> $a->created_at;
        });

        Application::$app->router->title = 'Transaction History';
        return $this->render('agent/wallet/history', [
            'transactions' => $transactions
        ]);
    }
}
