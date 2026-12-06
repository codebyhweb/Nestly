<?php

namespace app\models;

use core\DbModel;

class Property extends DbModel
{
    public int $agent_id = 0;
    public string $title = '';
    public string $description = '';
    public string $address = '';
    public string $city = '';
    public string $state = '';
    public string $zip = '';
    public string $type = 'apartment';
    public int $bedrooms = 1;
    public int $bathrooms = 1;
    public float $rent_amount = 0.0;
    public string $available_from = '';
    public int $is_roommate_slot = 0;
    public string $amenities = '[]';
    public string $images = '[]';
    public string $status = 'draft';
    public ?string $updated_at = '';

    public static function tableName(): string
    {
        return 'properties';
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function attributes(): array
    {
        return [
            'agent_id',
            'title',
            'description',
            'address',
            'city',
            'state',
            'zip',
            'type',
            'bedrooms',
            'bathrooms',
            'rent_amount',
            'available_from',
            'is_roommate_slot',
            'amenities',
            'images',
            'status'
        ];
    }

    public function rules(): array
    {
        return [
            'title' => [self::RULE_REQUIRED],
            'address' => [self::RULE_REQUIRED],
            'rent_amount' => [self::RULE_REQUIRED],
        ];
    }

    public function labels(): array
    {
        return [
            'title' => 'Property Title',
            'rent_amount' => 'Rent Amount',
            'is_roommate_slot' => 'Roommate Slot',
        ];
    }
}
