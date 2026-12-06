<?php

namespace app\controllers\agent;

use core\Controller;

class AgreementController extends Controller
{
    public function index()
    {
        $this->setLayout('agent');
        return $this->render('agent/agreements/index', [
            'agreements' => [] // Empty for now as there is no model
        ]);
    }
}
