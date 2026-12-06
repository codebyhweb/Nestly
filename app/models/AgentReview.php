<?php

namespace app\models;

use core\DbModel;

class AgentReview extends DbModel
{
    public int $agent_id = 0;
    public int $user_id = 0;
    public int $rating = 5;
    public ?string $review = null;
    public ?string $created_at = null;

    public static function tableName(): string
    {
        return 'agent_reviews';
    }

    public function attributes(): array
    {
        return ['agent_id', 'user_id', 'rating', 'review'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'rating' => [self::RULE_REQUIRED],
        ];
    }
}
