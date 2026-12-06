<?php

namespace app\controllers\agent;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\Agent;
use app\models\AgentVerification;

class ProfileController extends Controller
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
        Application::$app->router->title = 'My Profile';
        return $this->render('agent/profile/index', [
            'user' => Auth::user()
        ]);
    }

    public function edit(Request $request)
    {
        /** @var Agent $agent */
        $agent = Auth::user();
        
        if ($request->isPost()) {
            $data = $request->getBody();
            $agent->loadData($data);
            
            // Handle profile image upload (validated MIME + safe server-side filename)
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
                $safeName = store_upload($_FILES['profile_image'], 'agents', ['image/jpeg', 'image/png', 'image/webp']);
                if ($safeName) {
                    $agent->profile_image = '/uploads/agents/' . $safeName;
                }
            }
            
            if ($agent->validate() && $agent->save()) {
                Application::$app->session->setFlash('success', 'Profile updated successfully.');
                return Application::$app->response->redirect('/agent/profile');
            }
        }

        Application::$app->router->title = 'Edit Profile';
        return $this->render('agent/profile/edit', [
            'model' => $agent
        ]);
    }

    public function verification(Request $request)
    {
        /** @var Agent $agent */
        $agent = Auth::user();
        $verification = AgentVerification::findOne(['agent_id' => $agent->id]);
        
        if (!$verification) {
            $verification = new AgentVerification();
        }

        if ($request->isPost()) {
            if ($verification && in_array($verification->status, ['pending', 'approved'])) {
                $statusMsg = $verification->status === 'approved' ? 'already approved' : 'currently pending review';
                Application::$app->session->setFlash('error', "Your verification is $statusMsg. You cannot resubmit at this time.");
                return Application::$app->response->redirect('/agent/verification');
            }

            $verification->loadData($request->getBody());
            $verification->agent_id = $agent->id;
            $verification->status = 'pending';
            
            // Handle document upload (validated MIME + safe server-side filename)
            if (isset($_FILES['id_document']) && $_FILES['id_document']['error'] === UPLOAD_ERR_OK) {
                $safeName = store_upload($_FILES['id_document'], 'verifications', ['application/pdf', 'image/jpeg', 'image/png']);
                if ($safeName) {
                    $verification->id_document = '/uploads/verifications/' . $safeName;
                }
            }
            
            if ($verification->validate() && $verification->save()) {
                // Update agent status
                $agent->verification_status = 'pending';
                $agent->save();
                
                Application::$app->session->setFlash('success', 'Verification documents submitted successfully.');
                return Application::$app->response->redirect('/agent/verification');
            }
        }

        Application::$app->router->title = 'Identity Verification';
        return $this->render('agent/profile/verification', [
            'verification' => $verification,
            'agent' => $agent
        ]);
    }
}
