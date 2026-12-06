<?php

namespace app\models;

use core\DbModel;

class AdminPermission extends DbModel
{
    public int $id = 0;
    public string $name = '';
    public string $display_name = '';
    public string $description = '';
    public ?string $created_at = null;

    public static function tableName(): string
    {
        return 'admin_permissions';
    }

    public function attributes(): array
    {
        return ['name', 'display_name', 'description'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'name' => [self::RULE_REQUIRED, [self::RULE_UNIQUE, 'class' => self::class]],
            'display_name' => [self::RULE_REQUIRED],
        ];
    }
}
