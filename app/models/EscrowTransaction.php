<?php

namespace app\models;

use core\DbModel;

class EscrowTransaction extends DbModel
{
    public int $id = 0;
    public ?string $uuid = null;
    public int $user_id = 0;
    public int $agent_id = 0;
    public int $listing_id = 0;
    public float $amount = 0.0;
    public float $commission_rate = 3.00;
    public float $commission_amount = 0.0;
    public float $net_amount = 0.0;
    public string $status = 'pending'; // pending, held, released, disputed, refunded
    public ?string $inspection_date = null;
    public ?string $inspection_time = null;
    public string $inspection_status = 'not_scheduled'; // not_scheduled, scheduled, completed, missed
    public ?string $payment_reference = null;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    public static function tableName(): string
    {
        return 'escrow_transactions';
    }

    public function attributes(): array
    {
        return [
            'uuid', 'user_id', 'agent_id', 'listing_id', 'amount', 
            'commission_rate', 'commission_amount', 'net_amount',
            'status', 'inspection_date', 'inspection_time', 'inspection_status', 'payment_reference'
        ];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'user_id' => [self::RULE_REQUIRED],
            'agent_id' => [self::RULE_REQUIRED],
            'listing_id' => [self::RULE_REQUIRED],
            'amount' => [self::RULE_REQUIRED],
        ];
    }

    public function save(): bool
    {
        if (empty($this->uuid)) {
            $this->uuid = $this->generateUuid();
        }
        return parent::save();
    }

    public function getListing(): ?Listing
    {
        return Listing::findOne(['id' => $this->listing_id]);
    }

    public function getAgent(): ?Agent
    {
        return Agent::findOne(['id' => $this->agent_id]);
    }

    public function getUser(): ?User
    {
        return User::findOne(['id' => $this->user_id]);
    }

    public static function getForUser(int $userId): array
    {
        return self::getAll(['user_id' => $userId]);
    }

    public static function getForAgent(int $agentId): array
    {
        return self::getAll(['agent_id' => $agentId]);
    }
}
