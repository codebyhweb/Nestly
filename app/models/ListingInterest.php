<?php

namespace app\models;

use core\DbModel;

/**
 * @property string|null $created_at
 */
class ListingInterest extends DbModel
{
    public int $listing_id = 0;
    public int $user_id = 0;
    public ?string $created_at = null;

    public static function tableName(): string
    {
        return 'listing_interests';
    }

    public function attributes(): array
    {
        return ['listing_id', 'user_id'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [];
    }

    public function getListing(): ?Listing
    {
        return Listing::findOne(['id' => $this->listing_id]);
    }

    public function getUser(): ?User
    {
        return User::findOne(['id' => $this->user_id]);
    }
}
