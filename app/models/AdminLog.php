<?php

namespace app\models;

use core\DbModel;
use core\Auth;

class AdminLog extends DbModel
{
    public int $admin_id = 0;
    public string $action = '';
    public string $description = '';
    public ?string $created_at = null;

    public static function tableName(): string
    {
        return 'admin_logs';
    }

    public function attributes(): array
    {
        return ['admin_id', 'action', 'description'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [];
    }

    public static function log(string $action, string $description)
    {
        $log = new self();
        $log->admin_id = Auth::user()->id;
        $log->action = $action;
        $log->description = $description;
        return $log->save();
    }

    public function getAdmin()
    {
        return Admin::findOne(['id' => $this->admin_id]);
    }
}
