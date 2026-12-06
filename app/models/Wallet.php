<?php

namespace app\models;

use core\DbModel;

class Wallet extends DbModel
{
    public string $owner_type = ''; // 'user' or 'agent'
    public int $owner_id = 0;
    public float $balance = 0.00;
    public string $currency = 'NGN';
    public string $status = 'active';

    public static function tableName(): string
    {
        return 'wallets';
    }

    public function attributes(): array
    {
        return ['owner_type', 'owner_id', 'balance', 'currency', 'status'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [];
    }

    /**
     * Get or create wallet for an owner
     */
    public static function getForOwner(string $type, int $id): ?Wallet
    {
        $wallet = self::findOne(['owner_type' => $type, 'owner_id' => $id]);
        if (!$wallet) {
            $wallet = new Wallet();
            $wallet->owner_type = $type;
            $wallet->owner_id = $id;
            $wallet->balance = 0.00;
            $wallet->save();
        }
        return $wallet;
    }

    public function credit(float $amount, string $category, string $reference, string $description = ''): bool
    {
        $balanceBefore = $this->balance;
        $this->balance += $amount;
        if ($this->save()) {
            $transaction = new WalletTransaction();
            $transaction->wallet_id = $this->id;
            $transaction->type = 'credit';
            $transaction->category = $category;
            $transaction->amount = $amount;
            $transaction->balance_before = $balanceBefore;
            $transaction->balance_after = $this->balance;
            $transaction->reference = $reference;
            $transaction->description = $description;
            $transaction->status = 'success';
            return $transaction->save();
        }
        return false;
    }

    public function debit(float $amount, string $category, string $reference, string $description = ''): bool
    {
        if ($this->balance < $amount) {
            return false;
        }
        $balanceBefore = $this->balance;
        $this->balance -= $amount;
        if ($this->save()) {
            $transaction = new WalletTransaction();
            $transaction->wallet_id = $this->id;
            $transaction->type = 'debit';
            $transaction->category = $category;
            $transaction->amount = $amount;
            $transaction->balance_before = $balanceBefore;
            $transaction->balance_after = $this->balance;
            $transaction->reference = $reference;
            $transaction->description = $description;
            $transaction->status = 'success';
            return $transaction->save();
        }
        return false;
    }
}
