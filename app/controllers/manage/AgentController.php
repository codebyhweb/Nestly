<?php

namespace app\controllers\manage;

use core\Controller;
use core\Request;
use core\Response;
use core\Application;
use core\Auth;
use app\models\Agent;
use app\models\Wallet;
use app\models\Listing;

class AgentController extends ManageController
{
    public function index(Request $request)
    {
        $search = $request->getBody()['q'] ?? '';
        $agents = Agent::getAll();

        if ($search) {
            $agents = array_filter($agents, function($agent) use ($search) {
                return stripos($agent->first_name, $search) !== false || 
                       stripos($agent->last_name, $search) !== false || 
                       stripos($agent->email, $search) !== false ||
                       stripos($agent->company_name, $search) !== false ||
                       stripos($agent->business_name, $search) !== false;
            });
        }

        return $this->render('manage/agents/index', [
            'agents' => $agents,
            'search' => $search
        ]);
    }

    public function view(Request $request, string $id)
    {
        $agent = Agent::findOne(['id' => $id]);
        if (!$agent) {
            Application::$app->session->setFlash('error', 'Agent not found.');
            return Application::$app->response->redirect('/manage/agents');
        }

        $wallet = Wallet::findOne(['owner_type' => 'agent', 'owner_id' => $agent->id]);
        $listings = Listing::getAll(['agent_id' => $agent->id]);

        return $this->render('manage/agents/view', [
            'agent' => $agent,
            'wallet' => $wallet,
            'listings' => $listings
        ]);
    }

    public function updateStatus(Request $request, string $id)
    {
        $agent = Agent::findOne(['id' => $id]);
        if (!$agent) {
            Application::$app->session->setFlash('error', 'Agent not found.');
            return Application::$app->response->redirect('/manage/agents');
        }

        $status = (int)($request->getBody()['status'] ?? 1);
        if (in_array($status, [0, 1])) {
            $agent->status = $status;
            if ($agent->save()) {
                $statusText = $status === 1 ? 'activated' : 'suspended';
                Application::$app->session->setFlash('success', "Agent account has been $statusText.");
            } else {
                Application::$app->session->setFlash('error', 'Failed to update agent status.');
            }
        }

        return Application::$app->response->redirect("/manage/agents/$id");
    }

    public function verify(Request $request, string $id)
    {
        $agent = Agent::findOne(['id' => $id]);
        if (!$agent) {
            Application::$app->session->setFlash('error', 'Agent not found.');
            return Application::$app->response->redirect('/manage/agents');
        }

        $agent->is_verified = 1;
        $agent->verification_status = 'verified';
        if ($agent->save()) {
            Application::$app->session->setFlash('success', 'Agent has been verified.');
        } else {
            Application::$app->session->setFlash('error', 'Failed to verify agent.');
        }

        return Application::$app->response->redirect("/manage/agents/$id");
    }

    public function updateVerificationStatus(Request $request, string $id)
    {
        $agent = Agent::findOne(['id' => $id]);
        if (!$agent) {
            Application::$app->session->setFlash('error', 'Agent not found.');
            return Application::$app->response->redirect('/manage/agents');
        }

        $status = $request->getBody()['verification_status'] ?? '';
        if (in_array($status, ['pending', 'verified', 'rejected'])) {
            $agent->verification_status = $status;
            if ($status === 'verified') {
                $agent->is_verified = 1;
            }
            if ($agent->save()) {
                Application::$app->session->setFlash('success', "Agent verification status updated to $status.");
            } else {
                Application::$app->session->setFlash('error', 'Failed to update verification status.');
            }
        }

        return Application::$app->response->redirect("/manage/agents/$id");
    }
}
