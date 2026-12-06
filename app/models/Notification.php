<?php

namespace app\models;

use core\DbModel;

class Notification extends DbModel
{
    public int $id = 0;
    public string $recipient_type = ''; // user or agent
    public int $recipient_id = 0;
    public string $title = '';
    public string $message = '';
    public ?string $type = null; // chat, payment, listing, roommate, wallet, escrow, support, system
    public ?int $reference_id = null;
    public int $is_read = 0;
    public ?string $created_at = null;

    public static function tableName(): string
    {
        return 'notifications';
    }

    public function attributes(): array
    {
        return ['uuid', 'recipient_type', 'recipient_id', 'title', 'message', 'type', 'reference_id', 'is_read'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'recipient_type' => [self::RULE_REQUIRED],
            'recipient_id' => [self::RULE_REQUIRED],
            'title' => [self::RULE_REQUIRED],
            'message' => [self::RULE_REQUIRED],
        ];
    }

    /**
     * Send a notification
     */
    public static function notify(string $recipientType, int $recipientId, string $title, string $message, string $type = 'system', int $referenceId = null): bool
    {
        $notification = new self();
        $notification->recipient_type = $recipientType;
        $notification->recipient_id = $recipientId;
        $notification->title = $title;
        $notification->message = $message;
        $notification->type = $type;
        $notification->reference_id = $referenceId;
        
        $saved = $notification->save();
        
        if ($saved) {
            // Trigger email notification in background (or synchronously if queue not setup)
            \app\services\EmailNotificationService::send($recipientType, $recipientId, $title, $message, $type, $referenceId);
        }
        
        return $saved;
    }

    /**
     * Get unread count for a recipient
     */
    public static function getUnreadCount(string $type, int $id): int
    {
        $sql = "SELECT COUNT(*) FROM notifications WHERE recipient_type = :type AND recipient_id = :id AND is_read = 0";
        $stmt = self::prepare($sql);
        $stmt->bindValue(':type', $type);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    /**
     * Get all notifications for a recipient
     */
    public static function getForRecipient(string $type, int $id, int $limit = 50): array
    {
        $sql = "SELECT * FROM notifications 
                WHERE recipient_type = :type AND recipient_id = :id 
                ORDER BY created_at DESC LIMIT :limit";
        $stmt = self::prepare($sql);
        $stmt->bindValue(':type', $type);
        $stmt->bindValue(':id', $id);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_CLASS, self::class);
    }

    /**
     * Mark all as read
     */
    public static function markAllAsRead(string $type, int $id): bool
    {
        $sql = "UPDATE notifications SET is_read = 1 WHERE recipient_type = :type AND recipient_id = :id";
        $stmt = self::prepare($sql);
        $stmt->bindValue(':type', $type);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    /**
     * Get redirection URL based on type and reference_id
     */
    public function getUrl(): string
    {
        $prefix = ($this->recipient_type === 'agent') ? '/agent' : '/me';
        
        switch ($this->type) {
            case 'chat':
                $chat = Chat::findOne(['id' => $this->reference_id]);
                if ($this->recipient_type === 'agent') {
                    return "/agent/chat/" . ($chat->uuid ?? '');
                }
                return "/me/messages/" . ($chat->uuid ?? '');
            case 'listing':
                $listing = Listing::findOne(['id' => $this->reference_id]);
                return $prefix . "/listings/view/" . ($listing->uuid ?? '');
            case 'roommate':
                $request = RoommateRequest::findOne(['id' => $this->reference_id]);
                return $prefix . "/roommates/view/" . ($request->uuid ?? '');
            case 'payment':
            case 'wallet':
                return $prefix . "/wallet/history";
            case 'support':
                $ticket = SupportTicket::findOne(['id' => $this->reference_id]);
                return $prefix . "/support/" . ($ticket->uuid ?? '');
            default:
                return $prefix . "/dashboard";
        }
    }
}
