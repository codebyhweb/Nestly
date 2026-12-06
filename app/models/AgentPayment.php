<?php

namespace app\models;

use core\DbModel;

class AgentPayment extends DbModel
{
    public ?string $uuid = null;
    public int $agent_id = 0;
    public ?int $listing_id = null;
    public float $amount = 0.0;
    public string $payment_method = 'secure_gateway';
    public string $reference = '';
    public string $status = 'pending';
    public ?string $paid_at = null;
    public ?int $wallet_transaction_id = null;
    public ?string $created_at = null;

    public static function tableName(): string
    {
        return 'agent_payments';
    }

    public function attributes(): array
    {
        return [
            'uuid', 'agent_id', 'listing_id', 'amount', 'payment_method', 
            'reference', 'status', 'paid_at', 'wallet_transaction_id'
        ];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'amount' => [self::RULE_REQUIRED],
            'reference' => [self::RULE_REQUIRED],
        ];
    }

    public function getListing(): ?Listing
    {
        return $this->listing_id ? Listing::findOne(['id' => $this->listing_id]) : null;
    }
}
