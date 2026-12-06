<?php

namespace app\models;

use core\DbModel;

class RoommateRequest extends DbModel
{
    public ?string $uuid = null;
    public int $user_id = 0;
    public ?int $state_id = null;
    public ?int $city_id = null;
    public ?int $axis_id = null;
    public ?string $title = '';
    public ?string $description = '';
    public ?float $budget_min = 0.0;
    public ?float $budget_max = 0.0;
    public ?string $preferred_location = '';
    public ?string $gender_preference = 'any';
    public ?string $lifestyle = 'flexible';
    public ?string $move_in_date = null;
    public ?string $status = 'active';
    public int $is_paid = 0;
    public float $amount_paid = 0.0;
    public int $is_featured = 0;
    public ?string $featured_until = null;
    public ?string $created_at = null;
    public int $is_flagged = 0;
    public ?string $moderation_notes = null;
    public ?string $updated_at = null;

    public static function tableName(): string
    {
        return 'roommate_requests';
    }

    public function attributes(): array
    {
        return [
            'uuid', 'user_id', 'state_id', 'city_id', 'axis_id', 
            'title', 'description', 'budget_min', 'budget_max',
            'preferred_location', 'gender_preference', 'lifestyle', 'move_in_date',
            'status', 'is_paid', 'amount_paid', 'is_featured', 'featured_until',
            'is_flagged', 'moderation_notes'
        ];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'title' => [self::RULE_REQUIRED],
            'budget_max' => [self::RULE_REQUIRED],
            'axis_id' => [self::RULE_REQUIRED],
        ];
    }

    public function save()
    {
        if (empty($this->uuid)) {
            $this->uuid = $this->generateUuid();
        }
        return parent::save();
    }

    /**
     * Count active roommate requests for a user.
     */
    public static function countForUser(int $userId, string $status = 'active'): int
    {
        $sql = "SELECT COUNT(*) FROM roommate_requests WHERE user_id = :user_id AND status = :status";
        $stmt = self::prepare($sql);
        $stmt->bindValue(':user_id', $userId);
        $stmt->bindValue(':status', $status);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function getState(): ?LocationState
    {
        return $this->state_id ? LocationState::findOne(['id' => $this->state_id]) : null;
    }

    public function getCity(): ?LocationCity
    {
        return $this->city_id ? LocationCity::findOne(['id' => $this->city_id]) : null;
    }

    public function getAxis(): ?LocationAxis
    {
        return $this->axis_id ? LocationAxis::findOne(['id' => $this->axis_id]) : null;
    }
}
