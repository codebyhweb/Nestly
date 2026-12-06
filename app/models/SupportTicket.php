<?php

namespace app\models;

use core\DbModel;

class SupportTicket extends DbModel
{
    public ?string $uuid = '';
    public string $user_type = ''; // 'user' or 'agent'
    public int $user_id = 0;
    public string $subject = '';
    public string $message = '';
    public string $category = 'general';
    public string $priority = 'medium';
    public string $status = 'open';
    public ?int $assigned_admin_id = null;

    public static function tableName(): string
    {
        return 'support_tickets';
    }

    public function attributes(): array
    {
        return ['uuid', 'user_type', 'user_id', 'subject', 'message', 'category', 'priority', 'status', 'assigned_admin_id'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'subject' => [self::RULE_REQUIRED],
            'message' => [self::RULE_REQUIRED],
            'category' => [self::RULE_REQUIRED],
        ];
    }

    public function getMessages()
    {
        return TicketMessage::getAll(['ticket_id' => $this->id]);
    }

    public function getAttachments()
    {
        return TicketAttachment::getAll(['ticket_id' => $this->id]);
    }

    public function getUser()
    {
        if ($this->user_type === 'user') {
            return User::findOne(['id' => $this->user_id]);
        }
        return Agent::findOne(['id' => $this->user_id]);
    }

    public function getStatusBadge()
    {
        $colors = [
            'open' => 'bg-blue-100 text-blue-700',
            'in_progress' => 'bg-yellow-100 text-yellow-700',
            'resolved' => 'bg-green-100 text-green-700',
            'closed' => 'bg-gray-100 text-gray-700',
        ];
        $color = $colors[$this->status] ?? 'bg-gray-100 text-gray-700';
        $label = str_replace('_', ' ', ucfirst($this->status));
        return "<span class='px-2.5 py-1 rounded-full text-xs font-bold $color'>$label</span>";
    }
}
