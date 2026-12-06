<?php

namespace app\models;

use core\DbModel;

class Dispute extends DbModel
{
    public ?string $uuid = '';
    public int $transaction_id = 0;
    public string $raised_by_type = ''; // 'user' or 'agent'
    public int $raised_by_id = 0;
    public string $reason = '';
    public string $status = 'open';
    public ?string $resolution = null;
    public ?int $resolved_by = null;
    public ?string $resolved_at = null;

    public static function tableName(): string
    {
        return 'disputes';
    }

    public function attributes(): array
    {
        return [
            'uuid', 'transaction_id', 'raised_by_type', 'raised_by_id', 
            'reason', 'status', 'resolution', 'resolved_by', 'resolved_at'
        ];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'reason' => [self::RULE_REQUIRED],
        ];
    }

    public function getTransaction()
    {
        return WalletTransaction::findOne(['id' => $this->transaction_id]);
    }

    public function getStatusBadge()
    {
        $colors = [
            'open' => 'bg-blue-100 text-blue-700',
            'under_review' => 'bg-yellow-100 text-yellow-700',
            'resolved' => 'bg-green-100 text-green-700',
            'rejected' => 'bg-red-100 text-red-700',
        ];
        $color = $colors[$this->status] ?? 'bg-gray-100 text-gray-700';
        $label = str_replace('_', ' ', ucfirst($this->status));
        return "<span class='px-2.5 py-1 rounded-full text-xs font-bold $color'>$label</span>";
    }
}
