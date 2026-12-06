<?php

namespace app\controllers\me;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\UserPayment;

class PaymentsController extends Controller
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
        $userId = Auth::user()->id;
        $payments = UserPayment::getAll(['user_id' => $userId]);

        // Sort by created_at desc
        usort($payments, function($a, $b) {
            return $b->created_at <=> $a->created_at;
        });

        Application::$app->router->title = 'My Payments';
        return $this->render('me/payments/index', [
            'payments' => $payments
        ]);
    }
}
