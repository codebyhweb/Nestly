<?php

namespace app\models;

use core\DbModel;

class AgentVerification extends DbModel
{
    public ?string $uuid = null;
    public int $agent_id = 0;
    public string $id_type = '';
    public string $id_number = '';
    public string $id_document = '';
    public ?string $submitted_at = null;
    public ?string $reviewed_at = null;
    public string $status = 'pending';
    public ?string $admin_note = null;

    public static function tableName(): string
    {
        return 'agent_verifications';
    }

    public function attributes(): array
    {
        return [
            'uuid', 'agent_id', 'id_type', 'id_number', 'id_document', 
            'status', 'admin_note'
        ];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'id_type' => [self::RULE_REQUIRED],
            'id_number' => [self::RULE_REQUIRED],
        ];
    }

    public function labels(): array
    {
        return [
            'id_type' => 'Identification Type',
            'id_number' => 'ID Number',
            'id_document' => 'Upload ID (Image/PDF)',
        ];
    }
}
