<?php

namespace app\controllers\manage;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\Dispute;
use app\models\WalletTransaction;
use app\models\Wallet;

class DisputeController extends ManageController
{
    public function index(Request $request)
    {
        Application::$app->router->title = 'Manage Disputes';
        $disputes = Dispute::getAll();

        return $this->render('manage/disputes/index', [
            'disputes' => $disputes
        ]);
    }

    public function view(Request $request)
    {
        $uuid = $request->getParam(0);
        $dispute = Dispute::findOne(['uuid' => $uuid]);
        
        if (!$dispute) {
            Application::$app->session->setFlash('error', 'Dispute not found.');
            return Application::$app->response->redirect('/manage/disputes');
        }

        Application::$app->router->title = 'Dispute Details';
        return $this->render('manage/disputes/view', [
            'dispute' => $dispute,
            'transaction' => $dispute->getTransaction()
        ]);
    }

    public function resolve(Request $request)
    {
        $uuid = $request->getParam(0);
        $dispute = Dispute::findOne(['uuid' => $uuid]);
        
        if (!$dispute) {
            return Application::$app->response->redirect('/manage/disputes');
        }

        if ($request->isPost()) {
            $data = $request->getBody();
            $dispute->status = $data['status'] ?? 'resolved';
            $dispute->resolution = $data['resolution'] ?? '';
            $dispute->resolved_by = Auth::user()->id;
            $dispute->resolved_at = date('Y-m-d H:i:s');
            
            if ($dispute->save()) {
                Application::$app->session->setFlash('success', 'Dispute marked as ' . $dispute->status);
            }
        }

        return Application::$app->response->redirect('/manage/disputes/' . $uuid);
    }

    public function refund(Request $request, string $uuid)
    {
        $dispute = Dispute::findOne(['uuid' => $uuid]);
        if (!$dispute || $dispute->status === 'resolved') {
            return Application::$app->response->redirect('/manage/disputes');
        }

        $escrow = $dispute->getTransaction();
        if ($escrow && $escrow->status === 'held') {
            // Logic to refund user
            $userWallet = Wallet::findOne(['owner_type' => 'user', 'owner_id' => $escrow->user_id]);
            if ($userWallet) {
                $userWallet->balance += $escrow->amount;
                $userWallet->save();
                
                $escrow->status = 'refunded';
                $escrow->save();

                $dispute->status = 'resolved';
                $dispute->resolution = 'Funds refunded to user wallet.';
                $dispute->resolved_by = Auth::user()->id;
                $dispute->resolved_at = date('Y-m-d H:i:s');
                $dispute->save();

                Application::$app->session->setFlash('success', 'Funds successfully refunded to student.');
            }
        }

        return Application::$app->response->redirect('/manage/disputes/' . $uuid);
    }

    public function release(Request $request, string $uuid)
    {
        $dispute = Dispute::findOne(['uuid' => $uuid]);
        if (!$dispute || $dispute->status === 'resolved') {
            return Application::$app->response->redirect('/manage/disputes');
        }

        $escrow = $dispute->getTransaction();
        if ($escrow && $escrow->status === 'held') {
            // Logic to release funds to agent (net of commission)
            $agentWallet = Wallet::findOne(['owner_type' => 'agent', 'owner_id' => $escrow->agent_id]);
            if ($agentWallet) {
                $agentWallet->balance += ($escrow->net_amount ?? $escrow->amount);
                $agentWallet->save();
                
                $escrow->status = 'released';
                $escrow->save();

                $dispute->status = 'resolved';
                $dispute->resolution = 'Funds released to agent wallet.';
                $dispute->resolved_by = Auth::user()->id;
                $dispute->resolved_at = date('Y-m-d H:i:s');
                $dispute->save();

                Application::$app->session->setFlash('success', 'Funds successfully released to agent.');
            }
        }

        return Application::$app->response->redirect('/manage/disputes/' . $uuid);
    }
}
