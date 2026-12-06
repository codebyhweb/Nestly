<?php

namespace app\models;

use core\DbModel;

class TicketAttachment extends DbModel
{
    public int $ticket_id = 0;
    public string $file_path = '';

    public static function tableName(): string
    {
        return 'ticket_attachments';
    }

    public function attributes(): array
    {
        return ['ticket_id', 'file_path'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [];
    }
}
