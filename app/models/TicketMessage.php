<?php

namespace app\models;

use core\DbModel;

class TicketMessage extends DbModel
{
    public int $ticket_id = 0;
    public string $sender_type = ''; // 'user', 'agent', 'admin'
    public int $sender_id = 0;
    public string $message = '';

    public static function tableName(): string
    {
        return 'ticket_messages';
    }

    public function attributes(): array
    {
        return ['ticket_id', 'sender_type', 'sender_id', 'message'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'message' => [self::RULE_REQUIRED],
        ];
    }

    public function getSenderName()
    {
        if ($this->sender_type === 'admin') {
            $admin = Admin::findOne(['id' => $this->sender_id]);
            return $admin ? $admin->name : 'Admin';
        } elseif ($this->sender_type === 'user') {
            $user = User::findOne(['id' => $this->sender_id]);
            return $user ? $user->getDisplayName() : 'User';
        } else {
            $agent = Agent::findOne(['id' => $this->sender_id]);
            return $agent ? $agent->getDisplayName() : 'Agent';
        }
    }
}
