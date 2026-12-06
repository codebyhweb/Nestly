<?php

namespace app\controllers\manage;

use core\Controller;
use core\Request;
use core\Response;
use core\Application;
use core\Auth;
use app\models\User;
use app\models\Wallet;

class UserController extends ManageController
{
    public function index(Request $request)
    {
        $search = $request->getBody()['q'] ?? '';
        $users = User::getAll();

        if ($search) {
            $users = array_filter($users, function($user) use ($search) {
                return stripos($user->first_name, $search) !== false || 
                       stripos($user->last_name, $search) !== false || 
                       stripos($user->email, $search) !== false;
            });
        }

        return $this->render('manage/users/index', [
            'users' => $users,
            'search' => $search
        ]);
    }

    public function view(Request $request, string $id)
    {
        $user = User::findOne(['id' => $id]);
        if (!$user) {
            Application::$app->session->setFlash('error', 'User not found.');
            return Application::$app->response->redirect('/manage/users');
        }

        $wallet = Wallet::findOne(['owner_type' => 'user', 'owner_id' => $user->id]);

        return $this->render('manage/users/view', [
            'user' => $user,
            'wallet' => $wallet
        ]);
    }

    public function updateStatus(Request $request, string $id)
    {
        $user = User::findOne(['id' => $id]);
        if (!$user) {
            Application::$app->session->setFlash('error', 'User not found.');
            return Application::$app->response->redirect('/manage/users');
        }

        $status = (int)($request->getBody()['status'] ?? 1);
        if (in_array($status, [0, 1])) {
            $user->status = $status;
            if ($user->save()) {
                $statusText = $status === 1 ? 'activated' : 'suspended';
                Application::$app->session->setFlash('success', "User account has been $statusText.");
            } else {
                Application::$app->session->setFlash('error', 'Failed to update user status.');
            }
        }

        return Application::$app->response->redirect("/manage/users/$id");
    }

    public function verify(Request $request, string $id)
    {
        $user = User::findOne(['id' => $id]);
        if (!$user) {
            Application::$app->session->setFlash('error', 'User not found.');
            return Application::$app->response->redirect('/manage/users');
        }

        $user->is_verified = 1;
        if ($user->save()) {
            Application::$app->session->setFlash('success', 'User has been verified.');
        } else {
            Application::$app->session->setFlash('error', 'Failed to verify user.');
        }

        return Application::$app->response->redirect("/manage/users/$id");
    }
}
