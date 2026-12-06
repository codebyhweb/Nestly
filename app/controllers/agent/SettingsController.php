<?php

namespace app\controllers\agent;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;

class SettingsController extends Controller
{
    public string $layout = 'agent';

    public function __construct()
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            Application::$app->response->redirect('/auth/signin');
        }
    }

    public function index(Request $request)
    {
        $agent = Auth::user();

        if ($request->isPost()) {
            $data = $request->getBody();
            
            // Handle Password Change
            if (!empty($data['current_password']) && !empty($data['new_password'])) {
                if (password_verify($data['current_password'], $agent->password)) {
                    if ($data['new_password'] === $data['confirm_password']) {
                        $agent->password = password_hash($data['new_password'], PASSWORD_DEFAULT);
                        if ($agent->save()) {
                            Application::$app->session->setFlash('success', 'Password changed successfully.');
                            \app\models\Notification::notify('agent', $agent->id, 'Security Alert', 'Your password was changed successfully.', 'security');
                        }
                    } else {
                        Application::$app->session->setFlash('error', 'New passwords do not match.');
                    }
                } else {
                    Application::$app->session->setFlash('error', 'Current password is incorrect.');
                }
            }
            
            return Application::$app->response->redirect('/agent/settings');
        }

        Application::$app->router->title = 'Account Settings';
        return $this->render('agent/settings/index', [
            'user' => $agent
        ]);
    }

    public function preferences(Request $request)
    {
        $agent = Auth::user();

        if ($request->isPost()) {
            $data = $request->getBody();
            
            $notificationTypes = ['chat', 'payment', 'listing', 'support', 'escrow'];
            $prefs = [];
            foreach ($notificationTypes as $type) {
                $prefs[$type] = isset($data['notify_' . $type]);
            }
            $agent->notification_preferences = json_encode($prefs);
            if ($agent->save()) {
                Application::$app->session->setFlash('success', 'Notification preferences updated.');
            }
            
            return Application::$app->response->redirect('/agent/settings/preferences');
        }

        Application::$app->router->title = 'Notification Preferences';
        return $this->render('agent/settings/preferences', [
            'user' => $agent
        ]);
    }
    public function privacy(Request $request)
    {
        $agent = Auth::user();

        if ($request->isPost()) {
            $data = $request->getBody();
            
            // Use notification_preferences to store privacy settings as well
            $prefs = json_decode($agent->notification_preferences ?? '[]', true);
            $prefs['privacy'] = [
                'public_profile' => isset($data['public_profile']),
                'show_phone' => isset($data['show_phone'])
            ];
            
            $agent->notification_preferences = json_encode($prefs);
            
            if ($agent->save()) {
                Application::$app->session->setFlash('success', 'Privacy settings updated.');
            }
            return Application::$app->response->redirect('/agent/settings/privacy');
        }

        Application::$app->router->title = 'Privacy & Account';
        return $this->render('agent/settings/privacy', [
            'user' => $agent
        ]);
    }

    public function deactivate(Request $request)
    {
        $agent = Auth::user();
        $agent->status = 0; // Deactivated
        if ($agent->save()) {
            \core\Auth::logout();
            Application::$app->session->setFlash('success', 'Your account has been deactivated.');
        }
        return Application::$app->response->redirect('/');
    }

    public function delete(Request $request)
    {
        $agent = Auth::user();
        $agent->status = 2; // Marked for Deletion (Soft delete)
        if ($agent->save()) {
            \core\Auth::logout();
            Application::$app->session->setFlash('success', 'Your account has been marked for deletion.');
        }
        return Application::$app->response->redirect('/');
    }
}
