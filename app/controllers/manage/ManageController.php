<?php

namespace app\controllers\manage;

use core\Controller;
use core\Auth;
use core\Application;

class ManageController extends Controller
{
    public string $layout = 'manage';

    public function __construct()
    {
        if (Auth::isGuest() || Auth::type() !== 'admin') {
            Application::$app->response->redirect('/manage/signin');
            exit;
        }


    }
}
