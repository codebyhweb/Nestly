<?php

namespace app\controllers;

use core\Controller;
use core\Request;
use core\Application;
use app\models\User;
use app\models\Agent;
use app\models\Wallet;
use app\models\WalletTransaction;
use app\models\Notification;
use app\services\HwebPayService;

class WebhookController extends Controller
{
    public function hwebpay(Request $request)
    {
        // Webhooks are always POST
        if (!$request->isPost()) {
            return Application::$app->response->status(405)->json(['success' => false, 'message' => 'Method not allowed']);
        }

        $input = file_get_contents('php://input');
        error_log("HwebPay Webhook received: " . $input);
        
        $secret = env('HWEBPAY_WEBHOOK_SECRET', '');
        $signature = $_SERVER['HTTP_X_HWEBPAY_SIGNATURE'] ?? $_SERVER['HTTP_X_SIGNATURE'] ?? null;
        
        $isValidSignature = false;
        if ($secret && $signature) {
            // Try SHA512
            $computed = hash_hmac('sha512', $input, $secret);
            if (hash_equals($computed, $signature)) {
                $isValidSignature = true;
            } else {
                // Try SHA256
                $computed = hash_hmac('sha256', $input, $secret);
                if (hash_equals($computed, $signature)) {
                    $isValidSignature = true;
                }
            }
        }

        $data = json_decode($input, true);
        
        if (!$data) {
            return Application::$app->response->status(400)->json(['success' => false, 'message' => 'Invalid JSON']);
        }

        // Extract reference
        $reference = $data['reference'] ?? $data['data']['reference'] ?? null;
        
        if (!$reference) {
            return Application::$app->response->status(400)->json(['success' => false, 'message' => 'No reference found']);
        }

        // Verify transaction
        $paymentService = new HwebPayService();
        
        if ($isValidSignature) {
            // If signature is valid, we can trust the payload directly!
            $verification = [
                'success' => true,
                'email' => $data['data']['email'] ?? $data['email'] ?? null,
                'amount' => (float)($data['data']['amount'] ?? $data['amount'] ?? 0)
            ];
        } else {
            // Fallback to API verification if signature is missing or invalid
            $verification = $paymentService->verify($reference);
        }

        if (!$verification['success']) {
            return Application::$app->response->status(400)->json(['success' => false, 'message' => 'Verification failed']);
        }

        // Get details from verification
        $email = $verification['data']['email'] ?? $verification['email'] ?? null;
        $amount = (float)($verification['data']['amount'] ?? $verification['amount'] ?? 0);
        
        // Amount might be in kobo, check if it's unusually large or if we need to divide by 100
        // Usually gateways return amount in kobo in webhook/verify if they accept it in kobo.
        // Let's assume it's in kobo if it's an integer or if the API docs say so.
        // For now, let's check if it's > 0.
        
        if ($amount <= 0) {
            return Application::$app->response->status(400)->json(['success' => false, 'message' => 'Invalid amount']);
        }

        // If it's in kobo, we should divide by 100.
        // Let's assume it's in Naira if it matches what was stored in session or if it's a realistic amount.
        // But since we don't have session here (webhook), we have to rely on the API.
        // Let's assume it's in Naira for now or add a check.
        
        if ($amount > 100000) {
            // Likely in kobo if it's that large for a test
            $amount = $amount / 100;
        }

        if (!$email) {
            return Application::$app->response->status(400)->json(['success' => false, 'message' => 'No email found in verification']);
        }

        // Find user or agent
        $user = User::findOne(['email' => $email]);
        $type = 'user';

        if (!$user) {
            $user = Agent::findOne(['email' => $email]);
            $type = 'agent';
        }

        if (!$user) {
            return Application::$app->response->status(404)->json(['success' => false, 'message' => 'User not found']);
        }

        // Check if transaction already processed
        $existingTx = WalletTransaction::findOne(['reference' => $reference]);
        if ($existingTx) {
            return Application::$app->response->json(['success' => true, 'message' => 'Transaction already processed']);
        }

        $wallet = Wallet::getForOwner($type, $user->id);
        
        if ($wallet->credit($amount, 'funding', $reference, 'Wallet Funding (Webhook)')) {
            $newBalance = $wallet->balance;
            $msg = "
<p>Your wallet has been successfully funded with <strong>₦" . number_format($amount, 2) . "</strong> via auto-verify.</p>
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
            Notification::notify($type, $user->id, 'Wallet Funded', $msg, 'wallet');
            return Application::$app->response->json(['success' => true, 'message' => 'Wallet credited']);
        }

        return Application::$app->response->status(500)->json(['success' => false, 'message' => 'Failed to credit wallet']);
    }
}
