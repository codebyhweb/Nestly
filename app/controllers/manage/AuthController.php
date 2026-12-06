<?php

namespace app\controllers\manage;

use core\Controller;
use core\Request;
use core\Response;
use core\Application;
use core\Auth;
use app\models\Admin;

class AuthController extends Controller
{
    public string $layout = 'auth';

    public function signin(Request $request)
    {
        if (!Auth::isGuest() && Auth::type() === 'admin') {
            return Application::$app->response->redirect('/manage/dashboard');
        }

        if ($request->isPost()) {
            $data = $request->getBody();
            $email = $data['email'] ?? '';
            $password = $data['password'] ?? '';

            if (Auth::attempt($email, $password, 'admin')) {
                Application::$app->session->setFlash('success', 'Welcome to the Control Center.');
                return Application::$app->response->redirect('/manage/dashboard');
            }

            Application::$app->session->setFlash('error', 'Invalid email or password.');
        }

        return $this->render('manage/auth/signin');
    }

    public function signout()
    {
        Auth::logout();
        return Application::$app->response->redirect('/manage/signin');
    }
}
