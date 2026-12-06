<?php

namespace app\controllers\me;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\User;

class ProfileController extends Controller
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
        $user = Auth::user();
        Application::$app->router->title = 'My Profile';
        return $this->render('me/profile/index', [
            'user' => $user
        ]);
    }

    public function edit(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        
        if ($request->isPost()) {
            $data = $request->getBody();
            $user->loadData($data);
            
            // Handle image upload (validated MIME + safe server-side filename)
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
                $safeName = store_upload($_FILES['profile_image'], '', ['image/jpeg', 'image/png', 'image/webp']);
                if ($safeName) {
                    $user->profile_image = $safeName;
                }
            }

            if ($user->save()) {
                Application::$app->session->setFlash('success', 'Profile updated successfully.');
                return Application::$app->response->redirect('/me/profile');
            }
        }

        Application::$app->router->title = 'Edit Profile';
        return $this->render('me/profile/edit', [
            'user' => $user
        ]);
    }

    public function settings(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        
        if ($request->isPost()) {
            $data = $request->getBody();
            $user->loadData($data);
            
            // Handle image upload (validated MIME + safe server-side filename)
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
                $safeName = store_upload($_FILES['profile_image'], '', ['image/jpeg', 'image/png', 'image/webp']);
                if ($safeName) {
                    $user->profile_image = $safeName;
                }
            }

            if ($user->save()) {
                Application::$app->session->setFlash('success', 'Profile updated successfully.');
                return Application::$app->response->redirect('/me/settings');
            }
        }

        Application::$app->router->title = 'Settings';
        return $this->render('me/profile/settings', [
            'user' => $user
        ]);
    }

    public function password(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        
        if ($request->isPost()) {
            $data = $request->getBody();
            
            if (!empty($data['new_password'])) {
                if ($data['new_password'] !== $data['confirm_password']) {
                    Application::$app->session->setFlash('error', 'Passwords do not match.');
                } else {
                    $user->password = password_hash($data['new_password'], PASSWORD_DEFAULT);
                    if ($user->save()) {
                        Application::$app->session->setFlash('success', 'Password changed successfully.');
                        \app\models\Notification::notify('user', $user->id, 'Security Alert', 'Your password was changed successfully.', 'security');
                    }
                }
            }
            return Application::$app->response->redirect('/me/settings/password');
        }

        Application::$app->router->title = 'Change Password';
        return $this->render('me/profile/password', [
            'user' => $user
        ]);
    }

    public function preferences(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        
        if ($request->isPost()) {
            $data = $request->getBody();
            
            $notificationTypes = ['chat', 'payment', 'listing', 'roommate', 'support'];
            $prefs = [];
            foreach ($notificationTypes as $type) {
                $prefs[$type] = isset($data['notify_' . $type]);
            }
            $user->notification_preferences = json_encode($prefs);
            if ($user->save()) {
                Application::$app->session->setFlash('success', 'Notification preferences updated.');
            }
            return Application::$app->response->redirect('/me/settings/preferences');
        }

        Application::$app->router->title = 'Notification Preferences';
        return $this->render('me/profile/preferences', [
            'user' => $user
        ]);
    }
    public function privacy(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if ($request->isPost()) {
            $data = $request->getBody();
            
            // Use notification_preferences to store privacy settings as well
            $prefs = json_decode($user->notification_preferences ?? '[]', true);
            $prefs['privacy'] = [
                'public_profile' => isset($data['public_profile']),
                'show_phone' => isset($data['show_phone'])
            ];
            
            $user->notification_preferences = json_encode($prefs);
            
            if ($user->save()) {
                Application::$app->session->setFlash('success', 'Privacy settings updated.');
            }
            return Application::$app->response->redirect('/me/settings/privacy');
        }

        Application::$app->router->title = 'Privacy & Account';
        return $this->render('me/profile/privacy', [
            'user' => $user
        ]);
    }

    public function deactivate(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $user->status = 0; // Deactivated
        if ($user->save()) {
            \core\Auth::logout();
            Application::$app->session->setFlash('success', 'Your account has been deactivated.');
        }
        return Application::$app->response->redirect('/');
    }

    public function delete(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $user->status = 2; // Marked for Deletion (Soft delete)
        if ($user->save()) {
            \core\Auth::logout();
            Application::$app->session->setFlash('success', 'Your account has been marked for deletion.');
        }
        return Application::$app->response->redirect('/');
    }
}

