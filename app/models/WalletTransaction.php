<?php

namespace app\models;

use core\DbModel;

class WalletTransaction extends DbModel
{
    public int $wallet_id = 0;
    public string $type = ''; // 'credit', 'debit'
    public string $category = ''; // 'funding', 'listing_payment', etc.
    public float $amount = 0.00;
    public float $balance_before = 0.00;
    public float $balance_after = 0.00;
    public string $reference = '';
    public ?string $description = null;
    public string $status = 'pending';
    public ?string $created_at = null;

    public static function tableName(): string
    {
        return 'wallet_transactions';
    }

    public function attributes(): array
    {
        return [
            'wallet_id', 'type', 'category', 'amount', 
            'balance_before', 'balance_after',
            'reference', 'description', 'status'
        ];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'wallet_id' => [self::RULE_REQUIRED],
            'type' => [self::RULE_REQUIRED],
            'category' => [self::RULE_REQUIRED],
            'amount' => [self::RULE_REQUIRED],
            'reference' => [self::RULE_REQUIRED],
        ];
    }
}
