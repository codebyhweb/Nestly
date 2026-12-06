<?php

namespace app\controllers\me;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\Chat;
use app\models\Message;
use app\models\User;
use app\models\Agent;
use app\models\Notification;

class MessagesController extends Controller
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
        $chats = Chat::getForUser($userId);

        // Sort by last message date
        usort($chats, function ($a, $b) {
            $lastA = $a->getLastMessage();
            $lastB = $b->getLastMessage();
            $timeA = $lastA ? strtotime($lastA->created_at) : strtotime($a->created_at);
            $timeB = $lastB ? strtotime($lastB->created_at) : strtotime($b->created_at);
            return $timeB <=> $timeA;
        });

        Application::$app->router->title = 'Messages';
        return $this->render('me/messages/index', [
            'chats' => $chats,
            'userId' => $userId
        ]);
    }

    public function view(Request $request)
    {
        $uuid = $request->getParam(0);
        $chat = Chat::findOne(['uuid' => $uuid]);

        if (!$chat) {
            Application::$app->session->setFlash('error', 'Conversation not found.');
            return Application::$app->response->redirect('/me/messages');
        }

        $userId = Auth::user()->id;
        // Verify user is part of the chat
        if ($chat->user_one_id !== $userId && $chat->user_two_id !== $userId) {
            Application::$app->session->setFlash('error', 'Unauthorized access.');
            return Application::$app->response->redirect('/me/messages');
        }

        // Update my last_seen immediately
        $user = Auth::user();
        $user->last_seen = date('Y-m-d H:i:s');
        $user->save();

        // Mark messages as read (where I am the receiver)
        $sql = "UPDATE messages SET is_read = 1, is_delivered = 1 
                WHERE chat_id = :chat_id 
                AND (sender_type != 'user' OR sender_id != :my_id)";
        $statement = Application::$app->db->pdo->prepare($sql);
        $statement->bindValue(':chat_id', $chat->id);
        $statement->bindValue(':my_id', $userId);
        $statement->execute();

        $messages = $chat->getMessages();

        // Get other participant info
        $otherParticipant = null;
        if ($chat->agent_id) {
            $otherParticipant = Agent::findOne(['id' => $chat->agent_id]);
            if ($otherParticipant) {
                $otherParticipant->name = $otherParticipant->first_name . ' ' . $otherParticipant->last_name;
                $otherParticipant->type = 'Agent';
            }
        } else {
            $otherId = ($chat->user_one_id === $userId) ? $chat->user_two_id : $chat->user_one_id;
            $otherParticipant = User::findOne(['id' => $otherId]);
            if ($otherParticipant) {
                $otherParticipant->name = $otherParticipant->first_name . ' ' . $otherParticipant->last_name;
                $otherParticipant->type = 'Student';
            }
        }

        if (!$otherParticipant) {
            $otherParticipant = (object)[
                'name' => 'Unknown User',
                'type' => 'User',
                'profile_image' => null
            ];
        }

        $chats = Chat::getForUser($userId);
        usort($chats, function ($a, $b) {
            $lastA = $a->getLastMessage();
            $lastB = $b->getLastMessage();
            $timeA = $lastA ? strtotime($lastA->created_at) : strtotime($a->created_at);
            $timeB = $lastB ? strtotime($lastB->created_at) : strtotime($b->created_at);
            return $timeB <=> $timeA;
        });

        Application::$app->router->title = 'Chat with ' . $otherParticipant->name;
        return $this->render('me/messages/view', [
            'chat' => $chat,
            'messages' => $messages,
            'otherParticipant' => $otherParticipant,
            'userId' => $userId,
            'chats' => $chats
        ]);
    }

    public function send(Request $request)
    {
        if ($request->isPost()) {
            $data = $request->getBody();
            $chatUuid = $data['chat_uuid'] ?? null;
            $content = trim($data['message'] ?? '');

            $chat = Chat::findOne(['uuid' => $chatUuid]);
            if (!$chat) {
                return Application::$app->response->json(['success' => false, 'message' => 'Chat not found']);
            }

            $userId = Auth::user()->id;
            if ($chat->user_one_id !== $userId && $chat->user_two_id !== $userId) {
                return Application::$app->response->json(['success' => false, 'message' => 'Unauthorized']);
            }

            $message = new Message();
            $message->chat_id = $chat->id;
            $message->sender_id = $userId;
            $message->sender_type = 'user';
            $message->message = $content;
            $message->is_read = 0;
            $message->is_delivered = 0;

            // Check if recipient is online to mark as delivered
            if ($chat->agent_id) {
                $recipient = Agent::findOne(['id' => $chat->agent_id]);
            } else {
                $recipientId = ($chat->user_one_id === $userId) ? $chat->user_two_id : $chat->user_one_id;
                $recipient = User::findOne(['id' => $recipientId]);
            }
            if ($recipient && $recipient->isOnline()) {
                $message->is_delivered = 1;
            }
            if (!empty($_FILES['image']['name']) || !empty($_FILES['document']['name'])) {
                $message->is_uploading = true;
            }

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
                if ($chat->agent_id) {
                    Notification::notify('agent', $chat->agent_id, 'New Message', "New message from student $senderName", 'chat', $chat->id);
                } else {
                    $recipientId = ($chat->user_one_id === $userId) ? $chat->user_two_id : $chat->user_one_id;
                    Notification::notify('user', $recipientId, 'New Message', "New message from $senderName", 'chat', $chat->id);
                }
                return Application::$app->response->json(['success' => true]);
            } else {
                return Application::$app->response->json(['success' => false, 'message' => $message->errors['message'][0] ?? 'Failed to send message']);
            }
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
            $userId = Auth::user()->id;
            if ($chat->user_one_id !== $userId && $chat->user_two_id !== $userId) {
                return Application::$app->response->json(['success' => false, 'message' => 'Unauthorized']);
            }

            $chat->is_blocked = 1;
            $chat->blocked_by = $userId;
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
            $userId = Auth::user()->id;
            if ($chat->blocked_by !== $userId) {
                return Application::$app->response->json(['success' => false, 'message' => 'Unauthorized. Only the person who blocked can unblock.']);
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
        $userId = Auth::user()->id;
        $chats = Chat::getBlockedForUser($userId);

        return $this->render('me/messages/blocked', [
            'chats' => $chats,
            'userId' => $userId
        ]);
    }

    public function delete(Request $request)
    {
        $data = $request->getBody();
        $uuid = $data['uuid'] ?? null;
        if (!$uuid) return Application::$app->response->json(['success' => false, 'message' => 'Invalid request']);

        $chat = Chat::findOne(['uuid' => $uuid]);
        if ($chat) {
            $userId = Auth::user()->id;
            if ($chat->user_one_id !== $userId && $chat->user_two_id !== $userId) {
                return Application::$app->response->json(['success' => false, 'message' => 'Unauthorized']);
            }

            // Delete messages first then the chat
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

    public function heartbeat(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            $last_seen = date('Y-m-d H:i:s');
            $db = Application::$app->db;
            $type = Auth::type();
            $table = ($type === 'agent') ? 'agents' : 'users';

            $db->pdo->prepare("UPDATE $table SET last_seen = ? WHERE id = ?")
                ->execute([$last_seen, $user->id]);
        }
        Application::$app->response->header('Content-Type', 'application/json');
        return json_encode(['success' => true]);
    }

    public function status(Request $request, string $uuid)
    {
        $participant = User::findOne(['uuid' => $uuid]) ?: Agent::findOne(['uuid' => $uuid]);

        Application::$app->response->header('Content-Type', 'application/json');
        if (!$participant) {
            return json_encode(['online' => false, 'error' => 'Participant not found']);
        }

        return json_encode(['online' => $participant->isOnline()]);
    }
}
