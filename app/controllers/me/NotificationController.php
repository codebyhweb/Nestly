<?php

namespace app\controllers\me;

use core\Controller;
use core\Request;
use core\Response;
use core\Application;
use core\Auth;
use app\models\Notification;

class NotificationController extends Controller
{
    public string $layout = 'me';

    public function __construct()
    {
        if (Auth::isGuest() || Auth::type() !== 'user') {
            (new Response())->redirect('/auth/login');
        }
    }

    public function index()
    {
        $user = Auth::user();
        $notifications = Notification::getForRecipient('user', $user->id);
        
        return $this->render('me/notifications/index', [
            'notifications' => $notifications,
            'user' => $user
        ]);
    }

    public function read(Request $request, string $uuid)
    {
        if ($uuid) {
            $notification = Notification::findOne(['uuid' => $uuid, 'recipient_id' => Auth::user()->id, 'recipient_type' => 'user']);
            if ($notification) {
                $notification->is_read = 1;
                $notification->save();
                return Application::$app->response->redirect($notification->getUrl());
            }
        }
        return Application::$app->response->redirect('/me/notifications');
    }

    public function markAllRead()
    {
        Notification::markAllAsRead('user', Auth::user()->id);
        return Application::$app->response->redirect('/me/notifications');
    }
}
