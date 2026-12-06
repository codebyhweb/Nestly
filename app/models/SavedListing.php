<?php

namespace app\models;

use core\DbModel;

class SavedListing extends DbModel
{
    public int $user_id = 0;
    public int $listing_id = 0;
    public ?string $created_at = null;

    public static function tableName(): string
    {
        return 'saved_listings';
    }

    public function attributes(): array
    {
        return ['user_id', 'listing_id'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [];
    }

    public static function isSaved(int $userId, int $listingId): bool
    {
        $sql = "SELECT COUNT(*) FROM saved_listings WHERE user_id = :user_id AND listing_id = :listing_id";
        $stmt = self::prepare($sql);
        $stmt->bindValue(':user_id', $userId);
        $stmt->bindValue(':listing_id', $listingId);
        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function toggle(int $userId, int $listingId): bool
    {
        if (self::isSaved($userId, $listingId)) {
            $sql = "DELETE FROM saved_listings WHERE user_id = :user_id AND listing_id = :listing_id";
            $stmt = self::prepare($sql);
            $stmt->bindValue(':user_id', $userId);
            $stmt->bindValue(':listing_id', $listingId);
            $stmt->execute();
            return false; // now unsaved
        } else {
            $save = new self();
            $save->user_id = $userId;
            $save->listing_id = $listingId;
            $save->save();
            return true; // now saved
        }
    }

    public static function getForUser(int $userId): array
    {
        $sql = "SELECT l.* FROM listings l
                JOIN saved_listings sl ON sl.listing_id = l.id
                WHERE sl.user_id = :user_id
                ORDER BY sl.created_at DESC";
        $stmt = self::prepare($sql);
        $stmt->bindValue(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_CLASS, Listing::class);
    }
}
