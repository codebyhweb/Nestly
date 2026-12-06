<?php

namespace app\controllers\manage;

use core\Request;
use core\Response;
use core\Application;
use core\Auth;
use app\models\Wallet;
use app\models\WalletTransaction;
use app\models\UserPayment;
use app\models\AgentPayment;
use app\models\AdminLog;

class FinanceController extends ManageController
{
    public function index(Request $request)
    {
        $totalWallets = Wallet::count();
        $totalBalance = Application::$app->db->pdo->query("SELECT SUM(balance) FROM wallets")->fetchColumn();
        
        $recentTransactions = WalletTransaction::getAll([], 10);

        return $this->render('manage/finance/index', [
            'totalWallets' => $totalWallets,
            'totalBalance' => $totalBalance,
            'recentTransactions' => $recentTransactions
        ]);
    }

    public function transactions(Request $request)
    {
        $transactions = WalletTransaction::getAll();
        return $this->render('manage/finance/transactions', [
            'transactions' => $transactions
        ]);
    }

    public function wallets(Request $request)
    {
        $wallets = Wallet::getAll();
        return $this->render('manage/finance/wallets', [
            'wallets' => $wallets
        ]);
    }

    public function viewWallet(Request $request, string $uuid)
    {
        $wallet = Wallet::findByUuid($uuid);
        if (!$wallet) {
            Application::$app->session->setFlash('error', 'Wallet not found.');
            return Application::$app->response->redirect('/manage/finance/wallets');
        }

        $owner = $wallet->getOwner();
        $transactions = WalletTransaction::getAll(['wallet_id' => $wallet->id]);

        return $this->render('manage/finance/wallet_view', [
            'wallet' => $wallet,
            'owner' => $owner,
            'transactions' => $transactions
        ]);
    }

    public function adjustBalance(Request $request, string $uuid)
    {
        $wallet = Wallet::findByUuid($uuid);
        if (!$wallet) {
            return Application::$app->response->redirect('/manage/finance/wallets');
        }

        if ($request->isPost()) {
            $data = $request->getBody();
            $amount = (float)($data['amount'] ?? 0);
            $type = $data['type'] ?? 'credit'; // 'credit' or 'debit'
            $reason = $data['reason'] ?? 'Administrative Adjustment';

            if ($amount <= 0) {
                Application::$app->session->setFlash('error', 'Invalid amount.');
                return Application::$app->response->redirect("/manage/finance/wallets/$uuid");
            }

            if ($type === 'credit') {
                $wallet->balance += $amount;
            } else {
                if ($wallet->balance < $amount) {
                    Application::$app->session->setFlash('error', 'Insufficient funds for debit adjustment.');
                    return Application::$app->response->redirect("/manage/finance/wallets/$uuid");
                }
                $wallet->balance -= $amount;
            }

            if ($wallet->save()) {
                $transaction = new WalletTransaction();
                $transaction->wallet_id = $wallet->id;
                $transaction->type = $type;
                $transaction->category = 'adjustment';
                $transaction->amount = $amount;
                $transaction->reference = 'ADJ-' . strtoupper(bin2hex(random_bytes(4)));
                $transaction->description = $reason;
                $transaction->status = 'completed';
                $transaction->save();

                AdminLog::log('WALLET_ADJUSTMENT', "Adjusted wallet balance for {$wallet->owner_type} (ID: {$wallet->owner_id}). Type: {$type}, Amount: ₦{$amount}, Reason: {$reason}");

                Application::$app->session->setFlash('success', 'Wallet balance adjusted successfully.');
            }
        }

        return Application::$app->response->redirect("/manage/finance/wallets/$uuid");
    }
}
