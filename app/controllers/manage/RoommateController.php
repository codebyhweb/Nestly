<?php

namespace app\controllers\manage;

use core\Request;
use core\Response;
use core\Application;
use core\Auth;
use app\models\RoommateRequest;
use app\models\User;

class RoommateController extends ManageController
{
    public function index(Request $request)
    {
        $status = $request->getBody()['status'] ?? null;
        $where = [];
        if ($status) $where['status'] = $status;

        $requests = RoommateRequest::getAll($where);

        return $this->render('manage/roommates/index', [
            'requests' => $requests,
            'status' => $status
        ]);
    }

    public function view(Request $request, string $uuid)
    {
        $roommateRequest = RoommateRequest::findByUuid($uuid);
        if (!$roommateRequest) {
            Application::$app->session->setFlash('error', 'Roommate request not found.');
            return Application::$app->response->redirect('/manage/roommates');
        }

        $user = User::findOne(['id' => $roommateRequest->user_id]);

        return $this->render('manage/roommates/view', [
            'request' => $roommateRequest,
            'user' => $user
        ]);
    }

    public function updateStatus(Request $request, string $uuid)
    {
        $roommateRequest = RoommateRequest::findByUuid($uuid);
        if (!$roommateRequest) {
            Application::$app->session->setFlash('error', 'Roommate request not found.');
            return Application::$app->response->redirect('/manage/roommates');
        }

        if ($request->isPost()) {
            $status = $request->getBody()['status'] ?? null;
            if ($status) {
                $roommateRequest->status = $status;
                if ($roommateRequest->save()) {
                    Application::$app->session->setFlash('success', "Request status updated to $status.");
                }
            }
        }

        return Application::$app->response->redirect("/manage/roommates/$uuid");
    }

    public function flag(Request $request, string $uuid)
    {
        $roommateRequest = RoommateRequest::findByUuid($uuid);
        if (!$roommateRequest) {
            Application::$app->session->setFlash('error', 'Roommate request not found.');
            return Application::$app->response->redirect('/manage/roommates');
        }

        $roommateRequest->is_flagged = $roommateRequest->is_flagged ? 0 : 1;
        $statusText = $roommateRequest->is_flagged ? 'flagged' : 'unflagged';
        
        if ($roommateRequest->save()) {
            Application::$app->session->setFlash('success', "Request has been $statusText.");
        }

        return Application::$app->response->redirect("/manage/roommates/$uuid");
    }

    public function delete(Request $request, string $uuid)
    {
        $roommateRequest = RoommateRequest::findByUuid($uuid);
        if (!$roommateRequest) {
            Application::$app->session->setFlash('error', 'Roommate request not found.');
            return Application::$app->response->redirect('/manage/roommates');
        }

        if ($roommateRequest->delete()) {
            Application::$app->session->setFlash('success', 'Roommate request has been removed.');
        } else {
            Application::$app->session->setFlash('error', 'Failed to remove request.');
        }

        return Application::$app->response->redirect('/manage/roommates');
    }
}
