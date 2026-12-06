<?php

namespace app\controllers\manage;

use core\Request;
use core\Response;
use core\Application;
use core\Auth;
use app\models\Chat;
use app\models\Message;

class ChatController extends ManageController
{
    public function index(Request $request)
    {
        $flaggedOnly = $request->getBody()['flagged'] ?? null;
        $where = [];
        if ($flaggedOnly) $where['is_flagged'] = 1;

        $chats = Chat::getAll($where);

        return $this->render('manage/chats/index', [
            'chats' => $chats,
            'flaggedOnly' => $flaggedOnly
        ]);
    }

    public function view(Request $request, string $uuid)
    {
        $chat = Chat::findByUuid($uuid);
        if (!$chat) {
            Application::$app->session->setFlash('error', 'Chat session not found.');
            return Application::$app->response->redirect('/manage/chats');
        }

        // Privacy Warning for Admin
        Application::$app->session->setFlash('warning', 'Notice: You are entering an encrypted communication channel. Content is visible for moderation purposes only.');

        return $this->render('manage/chats/view', [
            'chat' => $chat,
            'messages' => $chat->getMessages(),
            'userOne' => $chat->getUserOne(),
            'userTwo' => $chat->getUserTwo() ?: $chat->getAgent(),
            'listing' => $chat->getListing()
        ]);
    }
}
