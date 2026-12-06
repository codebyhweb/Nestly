<?php

namespace app\controllers\manage;

use core\Request;
use core\Response;
use core\Application;
use core\Auth;
use app\models\Notification;
use app\models\User;
use app\models\Agent;

class NotificationController extends ManageController
{
    public function index(Request $request)
    {
        return $this->render('manage/notifications/index');
    }

    public function send(Request $request)
    {
        if ($request->isPost()) {
            $data = $request->getBody();
            $title = $data['title'] ?? '';
            $message = $data['message'] ?? '';
            $target = $data['target'] ?? 'all'; // 'all', 'students', 'agents'

            if (empty($title) || empty($message)) {
                Application::$app->session->setFlash('error', 'Title and message are required.');
                return Application::$app->response->redirect('/manage/notifications');
            }

            $count = 0;
            if ($target === 'all' || $target === 'students') {
                $students = User::getAll(['status' => 1]);
                foreach ($students as $student) {
                    Notification::notify('user', $student->id, $title, $message, 'system');
                    $count++;
                }
            }

            if ($target === 'all' || $target === 'agents') {
                $agents = Agent::getAll(['status' => 1]);
                foreach ($agents as $agent) {
                    Notification::notify('agent', $agent->id, $title, $message, 'system');
                    $count++;
                }
            }

            Application::$app->session->setFlash('success', "System broadcast sent to $count recipients.");
        }

        return Application::$app->response->redirect('/manage/notifications');
    }
}
