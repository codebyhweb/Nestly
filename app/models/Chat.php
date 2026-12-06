<?php

namespace app\models;

use core\DbModel;
use app\models\Message;
use app\models\Listing;
use app\models\User;
use app\models\Agent;

/**
 * @property string|null $uuid
 * @property string|null $created_at
 */
class Chat extends DbModel
{
    public ?string $uuid = null;
    public int $user_one_id = 0;
    public ?int $user_two_id = null;
    public ?int $agent_id = null;
    public ?int $listing_id = null;
    public int $is_flagged = 0;
    public ?string $flag_reason = null;
    public int $is_blocked = 0;
    public ?int $blocked_by = null;
    public ?string $created_at = null;

    public static function tableName(): string
    {
        return 'chats';
    }

    public function attributes(): array
    {
        return ['uuid', 'user_one_id', 'user_two_id', 'agent_id', 'listing_id', 'is_flagged', 'flag_reason', 'is_blocked', 'blocked_by'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [];
    }

    public function getMessages(): array
    {
        $sql = "SELECT * FROM messages WHERE chat_id = :chat_id ORDER BY created_at ASC";
        $statement = self::prepare($sql);
        $statement->bindValue(':chat_id', $this->id);
        $statement->execute();
        return $statement->fetchAll(\PDO::FETCH_CLASS, Message::class);
    }

    public function getListing(): ?Listing
    {
        if ($this->listing_id) {
            return Listing::findOne(['id' => $this->listing_id]);
        }
        return null;
    }

    public function getUserOne(): ?User
    {
        return User::findOne(['id' => $this->user_one_id]);
    }

    public function getUserTwo(): ?User
    {
        if ($this->user_two_id) {
            return User::findOne(['id' => $this->user_two_id]);
        }
        return null;
    }

    public function getAgent(): ?Agent
    {
        if ($this->agent_id) {
            return Agent::findOne(['id' => $this->agent_id]);
        }
        return null;
    }

    public function getLastMessage(): ?Message
    {
        $sql = "SELECT * FROM messages WHERE chat_id = :chat_id ORDER BY created_at DESC LIMIT 1";
        $statement = self::prepare($sql);
        $statement->bindValue(':chat_id', $this->id);
        $statement->execute();
        $message = $statement->fetchObject(Message::class);
        return $message ?: null;
    }

    public function getUnreadCount(string $receiverType, int $receiverId)
    {
        $sql = "SELECT COUNT(*) FROM messages 
                WHERE chat_id = :chat_id 
                AND is_read = 0 
                AND (sender_type != :receiver_type OR sender_id != :receiver_id)";
        $statement = self::prepare($sql);
        $statement->bindValue(':chat_id', $this->id);
        $statement->bindValue(':receiver_type', $receiverType);
        $statement->bindValue(':receiver_id', $receiverId);
        $statement->execute();
        return $statement->fetchColumn();
    }

    public static function getForUser(int $userId): array
    {
        $sql = "SELECT * FROM chats WHERE (user_one_id = :user_id1 OR user_two_id = :user_id2) AND is_blocked = 0 ORDER BY created_at DESC";
        $statement = self::prepare($sql);
        $statement->bindValue(':user_id1', $userId);
        $statement->bindValue(':user_id2', $userId);
        $statement->execute();
        return $statement->fetchAll(\PDO::FETCH_CLASS, static::class);
    }

    public static function getBlockedForUser(int $userId): array
    {
        $sql = "SELECT * FROM chats WHERE (user_one_id = :user_id1 OR user_two_id = :user_id2) AND is_blocked = 1 ORDER BY created_at DESC";
        $statement = self::prepare($sql);
        $statement->bindValue(':user_id1', $userId);
        $statement->bindValue(':user_id2', $userId);
        $statement->execute();
        return $statement->fetchAll(\PDO::FETCH_CLASS, static::class);
    }
}
