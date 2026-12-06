<?php

namespace app\controllers;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\Report;

class ReportController extends Controller
{
    public function submit(Request $request)
    {
        if (Auth::isGuest()) {
            return Application::$app->response->json(['success' => false, 'message' => 'Login required']);
        }

        $body = $request->getBody();
        $model = new Report();
        $model->loadData($body);
        
        $model->reporter_id = Auth::user()->id;
        $model->reporter_type = Auth::type(); // user or agent
        $model->status = 'pending';

        if ($model->validate() && $model->save()) {
            return Application::$app->response->json([
                'success' => true, 
                'message' => 'Thank you. Your report has been submitted for review.'
            ]);
        }

        return Application::$app->response->json([
            'success' => false, 
            'message' => 'Failed to submit report. Please check all fields.',
            'errors' => $model->errors
        ]);
    }
}
