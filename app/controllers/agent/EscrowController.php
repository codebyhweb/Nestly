<?php

namespace app\controllers\agent;

use core\Controller;
use core\Request;
use core\Response;
use core\Auth;
use app\models\EscrowTransaction;
use app\models\Notification;

class EscrowController extends Controller
{
    public string $layout = 'agent';

    public function __construct()
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            (new Response())->redirect('/auth/signin');
        }
    }

    public function index()
    {
        $transactions = EscrowTransaction::getAll(['agent_id' => Auth::user()->id]);
        
        // Sort by created_at DESC
        usort($transactions, function($a, $b) {
            return $b->created_at <=> $a->created_at;
        });

        return $this->render('agent/escrow/index', [
            'transactions' => $transactions
        ]);
    }
}
