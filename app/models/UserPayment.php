<?php

namespace app\models;

use core\DbModel;

class UserPayment extends DbModel
{
    public ?string $uuid = null;
    public int $user_id = 0;
    public string $type = 'roommate_post'; // roommate_post | activation_fee
    public float $amount = 0.0;
    public ?string $reference = null;
    public string $status = 'pending'; // pending | success | failed
    public ?string $paid_at = null;
    public ?string $created_at = null;

    public static function tableName(): string
    {
        return 'user_payments';
    }

    public function attributes(): array
    {
        return ['uuid', 'user_id', 'type', 'amount', 'reference', 'status', 'paid_at'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [];
    }

    public function save()
    {
        if (empty($this->uuid)) {
            $this->uuid = $this->generateUuid();
        }
        return parent::save();
    }

    /**
     * Create a payment record and deduct from wallet.
     * Returns true on success, false if insufficient balance.
     */
    public static function payViaWallet(int $userId, string $type, float $amount, string $description, ?string $reference = null): bool
    {
        $wallet = Wallet::getForOwner('user', $userId);

        if ($wallet->balance < $amount) {
            return false;
        }

        $reference = $reference ?: 'UP-' . strtoupper(uniqid());
        $paid = $wallet->debit($amount, $type, $reference, $description);

        if ($paid) {
            $payment = new self();
            $payment->user_id   = $userId;
            $payment->type      = $type;
            $payment->amount    = $amount;
            $payment->reference = $reference;
            $payment->status    = 'success';
            $payment->paid_at   = date('Y-m-d H:i:s');
            $payment->save();
        }

        return $paid;
    }
}
