<?php

namespace app\models;

use core\DbModel;

class Report extends DbModel
{
    public int $id = 0;
    public int $reporter_id = 0;
    public string $reporter_type = ''; // user, agent
    public int $reported_item_id = 0;
    public string $reported_item_type = ''; // listing, roommate_request, user, agent
    public string $reason = '';
    public ?string $description = null;
    public string $status = 'pending'; // pending, reviewed, resolved, dismissed
    public ?string $created_at = null;

    public static function tableName(): string
    {
        return 'reports';
    }

    public function attributes(): array
    {
        return [
            'reporter_id', 'reporter_type', 'reported_item_id', 'reported_item_type', 
            'reason', 'description', 'status'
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
            'reported_item_id' => [self::RULE_REQUIRED],
            'reported_item_type' => [self::RULE_REQUIRED],
        ];
    }
}
