<?php

namespace app\controllers\agent;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\Chat;
use app\models\Message;
use app\models\User;
use app\models\Notification;

class ChatController extends Controller
{
    public string $layout = 'agent';

    public function index(Request $request)
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            return Application::$app->response->redirect('/auth/signin');
        }

        $agentId = Auth::user()->id;
        
        // Fetch non-blocked chats for this agent
        $chats = Chat::getAll(['agent_id' => $agentId, 'is_blocked' => 0]);
        
        // Sort by last message created_at descending
        usort($chats, function($a, $b) {
            $lastA = $a->getLastMessage();
            $lastB = $b->getLastMessage();
            $timeA = $lastA ? strtotime($lastA->created_at) : strtotime($a->created_at);
            $timeB = $lastB ? strtotime($lastB->created_at) : strtotime($b->created_at);
            return $timeB - $timeA;
        });

        return $this->render('agent/chat/index', [
            'chats' => $chats
        ]);
    }

    public function view(Request $request, string $chat_uuid)
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            return Application::$app->response->redirect('/auth/signin');
        }

        $chat = Chat::findOne(['uuid' => $chat_uuid]);

        if (!$chat || $chat->agent_id !== Auth::user()->id) {
            Application::$app->session->setFlash('error', 'Chat not found.');
            return Application::$app->response->redirect('/agent/chat');
        }
        
        // Update my last_seen immediately
        $agent = Auth::user();
        $agent->last_seen = date('Y-m-d H:i:s');
        $agent->save();

        // Mark messages as read
        $db = Application::$app->db;
        $stmt = $db->pdo->prepare("UPDATE messages SET is_read = 1, is_delivered = 1 WHERE chat_id = ? AND sender_type = 'user'");
        $stmt->execute([$chat->id]);

        $messages = $chat->getMessages();

        $agentId = Auth::user()->id;
        $chats = Chat::getAll(['agent_id' => $agentId, 'is_blocked' => 0]);
        usort($chats, function($a, $b) {
            $lastA = $a->getLastMessage();
            $lastB = $b->getLastMessage();
            $timeA = $lastA ? strtotime($lastA->created_at) : strtotime($a->created_at);
            $timeB = $lastB ? strtotime($lastB->created_at) : strtotime($b->created_at);
            return $timeB - $timeA;
        });

        return $this->render('agent/chat/view', [
            'chat' => $chat,
            'messages' => $messages,
            'chats' => $chats,
            'agentId' => $agentId
        ]);
    }

    public function viewUser(Request $request, string $user_uuid)
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            return Application::$app->response->redirect('/auth/signin');
        }

        $user = User::findOne(['uuid' => $user_uuid]);

        if (!$user) {
            Application::$app->session->setFlash('error', 'User not found.');
            return Application::$app->response->redirect('/agent/chat');
        }

        return $this->render('agent/chat/user_profile', [
            'user' => $user
        ]);
    }

    public function send(Request $request)
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            return Application::$app->response->json(['success' => false, 'message' => 'Unauthorized']);
        }

        if ($request->isPost()) {
            $data = $request->getBody();
            $chatUuid = $data['chat_uuid'] ?? null;
            $chat = Chat::findOne(['uuid' => $chatUuid]);

            if (!$chat || $chat->agent_id !== Auth::user()->id) {
                return Application::$app->response->json(['success' => false, 'message' => 'Chat not found.']);
            }

            $message = new Message();
            $message->chat_id = $chat->id;
            $message->sender_type = 'agent';
            $message->sender_id = Auth::user()->id;
            $message->message = trim($data['message'] ?? '');
            $message->is_read = 0;
            $message->is_delivered = 0;

            // Check if student is online to mark as delivered
            $recipient = User::findOne(['id' => $chat->user_one_id]);
            if ($recipient && $recipient->isOnline()) {
                $message->is_delivered = 1;
            }

            // Check for attachments before validation
            if (!empty($_FILES['image']['name']) || !empty($_FILES['document']['name'])) {
                $message->is_uploading = true;
            }

            // Handle File Uploads
            if (!empty($_FILES['image']['name'])) {
                $file = $_FILES['image'];
                $cloudinaryService = new \app\services\CloudinaryService();
                $cloudinaryFile = $cloudinaryService->uploadFile($file, 'msg_img_' . time() . '_' . uniqid(), 'chats');
                
                if ($cloudinaryFile && isset($cloudinaryFile['id'])) {
                    $message->file_path = $cloudinaryFile['webViewLink']; // Store Cloudinary URL
                    $message->file_type = 'image';
                    $message->file_name = $file['name'];
                    $message->thumbnail_url = $cloudinaryFile['thumbnailLink'] ?? null;
                } else {
                    $errorMsg = $cloudinaryFile['error']['message'] ?? 'Failed to upload image to cloud storage.';
                    return Application::$app->response->json(['success' => false, 'message' => $errorMsg]);
                }
            } elseif (!empty($_FILES['document']['name'])) {
                $file = $_FILES['document'];
                $cloudinaryService = new \app\services\CloudinaryService();
                $cloudinaryFile = $cloudinaryService->uploadFile($file, 'msg_doc_' . time() . '_' . uniqid(), 'chats');
                
                if ($cloudinaryFile && isset($cloudinaryFile['id'])) {
                    $message->file_path = $cloudinaryFile['webViewLink']; // Store Cloudinary URL
                    $message->file_type = 'document';
                    $message->file_name = $file['name'];
                } else {
                    $errorMsg = $cloudinaryFile['error']['message'] ?? 'Failed to upload document to cloud storage.';
                    return Application::$app->response->json(['success' => false, 'message' => $errorMsg]);
                }
            }
            
            if ($message->validate() && $message->save()) {
                // Trigger Notification for recipient
                $senderName = Auth::user()->getDisplayName();
                Notification::notify('user', $chat->user_one_id, 'New Message', "New message from agent $senderName", 'chat', $chat->id);
                
                return Application::$app->response->json(['success' => true]);
            }

            return Application::$app->response->json(['success' => false, 'message' => $message->errors['message'][0] ?? 'Failed to send message']);
        }
        return Application::$app->response->json(['success' => false]);
    }

    public function block(Request $request)
    {
        $data = $request->getBody();
        $uuid = $data['uuid'] ?? null;
        if (!$uuid) return Application::$app->response->json(['success' => false, 'message' => 'Invalid request']);

        $chat = Chat::findOne(['uuid' => $uuid]);
        if ($chat) {
            if ($chat->agent_id !== Auth::user()->id) {
                return Application::$app->response->json(['success' => false, 'message' => 'Unauthorized']);
            }

            $chat->is_blocked = 1;
            $chat->blocked_by = Auth::user()->id;
            if ($chat->save()) {
                return Application::$app->response->json(['success' => true]);
            }
        }
        return Application::$app->response->json(['success' => false, 'message' => 'Failed to block conversation']);
    }

    public function unblock(Request $request)
    {
        $data = $request->getBody();
        $uuid = $data['uuid'] ?? null;
        if (!$uuid) return Application::$app->response->json(['success' => false, 'message' => 'Invalid request']);

        $chat = Chat::findOne(['uuid' => $uuid]);
        if ($chat) {
            if ($chat->blocked_by !== Auth::user()->id) {
                return Application::$app->response->json(['success' => false, 'message' => 'Unauthorized']);
            }

            $chat->is_blocked = 0;
            $chat->blocked_by = null;
            if ($chat->save()) {
                return Application::$app->response->json(['success' => true]);
            }
        }
        return Application::$app->response->json(['success' => false, 'message' => 'Failed to unblock conversation']);
    }

    public function blocked(Request $request)
    {
        $agentId = Auth::user()->id;
        $chats = Chat::getAll(['agent_id' => $agentId, 'is_blocked' => 1]);

        return $this->render('agent/chat/blocked', [
            'chats' => $chats,
            'agentId' => $agentId
        ]);
    }

    public function delete(Request $request)
    {
        $data = $request->getBody();
        $uuid = $data['uuid'] ?? null;
        if (!$uuid) return Application::$app->response->json(['success' => false, 'message' => 'Invalid request']);
        
        $chat = Chat::findOne(['uuid' => $uuid]);
        if ($chat) {
            if ($chat->agent_id !== Auth::user()->id) {
                return Application::$app->response->json(['success' => false, 'message' => 'Unauthorized']);
            }

            $db = Application::$app->db->pdo;
            $stmt = $db->prepare("DELETE FROM messages WHERE chat_id = ?");
            $stmt->execute([$chat->id]);
            
            $stmt = $db->prepare("DELETE FROM chats WHERE id = ?");
            if ($stmt->execute([$chat->id])) {
                return Application::$app->response->json(['success' => true]);
            }
        }
        return Application::$app->response->json(['success' => false, 'message' => 'Failed to delete conversation']);
    }
}
