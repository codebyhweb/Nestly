<?php

namespace app\models;

use core\DbModel;
use core\Application;

class Listing extends DbModel
{
    public ?string $uuid = null;
    public int $agent_id = 0;
    public string $title = '';
    public ?string $description = '';
    public float $recurring_payment = 0.0;
    public ?string $location = '';
    public ?string $address = '';
    public ?int $number_of_rooms = 1;
    public ?int $roommate_slots = 0;
    public ?int $slots_filled = 0;
    public ?string $status = 'draft';
    public int $is_paid = 0;
    public ?int $payment_id = null;
    public ?int $state_id = null;
    public ?int $city_id = null;
    public ?int $axis_id = null;

    // New Detailed Fields
    public string $property_type = 'apartment';
    public string $bathroom_type = 'private';
    public string $kitchen_type = 'private';
    public int $is_furnished = 0;
    public ?float $first_payment = 0.0;
    public ?string $available_from = null;
    public string $lease_length = '12 Months';
    public int $utilities_included = 0;
    public string $cleanliness = 'standard';
    public ?string $lifestyle_prefs = '[]';

    public int $is_flagged = 0;
    public ?string $rejection_reason = null;
    public ?string $moderation_notes = null;
    public ?string $reviewed_at = null;
    public ?string $featured_image = null;
    public ?string $featured_thumbnail = null;
    public ?string $video_path = null;
    public ?string $updated_at = '';

    public string $billing_cycle = 'yearly';

    // Joined Fields (Virtual)
    public ?string $agent_first = null;
    public ?string $agent_last = null;
    public ?string $agent_company = null;
    public ?string $state_name = null;
    public ?string $city_name = null;
    public ?string $axis_name = null;
    public ?string $state_code = null;
    public ?string $state_thumbnail = null;

    public static function tableName(): string
    {
        return 'listings';
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function attributes(): array
    {
        return [
            'uuid',
            'agent_id',
            'title',
            'description',
            'recurring_payment',
            'billing_cycle',
            'location',
            'address',
            'number_of_rooms',
            'roommate_slots',
            'slots_filled',
            'status',
            'is_paid',
            'payment_id',
            'state_id',
            'city_id',
            'axis_id',
            'property_type',
            'bathroom_type',
            'kitchen_type',
            'is_furnished',
            'available_from',
            'lease_length',
            'utilities_included',
            'cleanliness',
            'lifestyle_prefs',
            'first_payment',
            'is_flagged',
            'rejection_reason',
            'moderation_notes',
            'reviewed_at',
            'featured_image',
            'featured_thumbnail',
            'video_path'
        ];
    }

    public function getThumbnailUrl(): string
    {
        if ($this->featured_thumbnail) {
            return $this->featured_thumbnail;
        }
        
        if ($this->featured_image && strpos($this->featured_image, 'cloudinary.com') !== false) {
            // Generate a Cloudinary transformation URL on the fly
            return str_replace('/upload/', '/upload/c_fill,w_300,h_300,g_auto,f_auto,q_auto/', $this->featured_image);
        }

        return $this->featured_image ?: '/assets/images/properties/apartment-1.png';
    }

    public function rules(): array
    {
        return [
            'title' => [self::RULE_REQUIRED],
            'recurring_payment' => [self::RULE_REQUIRED],
            'billing_cycle' => [self::RULE_REQUIRED],
            'first_payment' => [self::RULE_REQUIRED],
            'address' => [self::RULE_REQUIRED],
        ];
    }

    public function labels(): array
    {
        return [
            'title' => 'Listing Title',
            'recurring_payment' => 'Recurring Payment',
            'billing_cycle' => 'Billing Cycle',
            'first_payment' => 'First Payment',
            'number_of_rooms' => 'Number of Rooms',
            'roommate_slots' => 'Roommate Slots Available',
        ];
    }

    public function getState(): ?LocationState
    {
        return $this->state_id ? LocationState::findOne(['id' => $this->state_id]) : null;
    }

    public function getCity(): ?LocationCity
    {
        return $this->city_id ? LocationCity::findOne(['id' => $this->city_id]) : null;
    }

    public function getImages(): array
    {
        $db = Application::$app->db;
        $stmt = $db->pdo->prepare("SELECT * FROM listing_images WHERE listing_id = ?");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getAxis(): ?LocationAxis
    {
        return $this->axis_id ? LocationAxis::findOne(['id' => $this->axis_id]) : null;
    }

    public static function getPropertyTypes(): array
    {
        return [
            'apartment' => 'Apartment',
            'single_room' => 'Single Room',
            'self_contain' => 'Self-Contain',
            'mini_flat' => 'Mini Flat',
            'shared_apartment' => 'Shared Apartment',
            'multi_bedroom' => 'Multi Bedroom Flats',
            'duplex' => 'Duplex',
            'bungalow' => 'Bungalow'
        ];
    }
}
