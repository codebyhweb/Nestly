<?php

namespace app\models;

use core\DbModel;

/**
 * @property string|null $profile_image
 */
class User extends DbModel
{
    public int $id = 0;
    public ?string $uuid = null;
    public string $email = '';
    public string $password = '';
    public ?string $first_name = '';
    public ?string $last_name = '';
    public ?string $phone = '';
    public string $username = '';
    public int $status = 1;
    public int $is_verified = 0;
    public string $confirmPassword = '';
    public ?string $otp_code = null;
    public ?string $otp_expires_at = null;
    public ?string $verification_token = null;
    public ?string $email_verified_at = null;
    public ?string $reset_password_token = null;
    public ?string $reset_token_expires_at = null;
    public ?string $last_seen = null;
    public ?string $profile_image = null;
    public ?string $notification_preferences = null;
    public ?string $created_at = null;

    public static function tableName(): string
    {
        return 'users';
    }

    public function attributes(): array
    {
        return [
            'uuid', 'email', 'username', 'password', 'first_name', 'last_name', 
            'phone', 'status', 'is_verified', 'profile_image', 'verification_token', 'email_verified_at', 
            'reset_password_token', 'reset_token_expires_at', 'otp_code', 'otp_expires_at', 'last_seen',
            'notification_preferences'
        ];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [
            'first_name' => [self::RULE_REQUIRED],
            'last_name' => [self::RULE_REQUIRED],
            'email' => [self::RULE_REQUIRED, self::RULE_EMAIL, [self::RULE_UNIQUE, 'class' => self::class]],
            'username' => [self::RULE_REQUIRED, [self::RULE_UNIQUE, 'class' => self::class]],
            'password' => [self::RULE_REQUIRED, [self::RULE_MIN, 'min' => 8]],
            'confirmPassword' => [self::RULE_REQUIRED, [self::RULE_MATCH, 'match' => 'password']],
        ];
    }

    public function save()
    {
        if (empty($this->id)) {
            $this->password = password_hash($this->password, PASSWORD_DEFAULT);
        }
        return parent::save();
    }

    public function getDisplayName(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getAvatar(): string
    {
        return $this->profile_image ? '/public/uploads/' . $this->profile_image : '/assets/images/avatars/male-student.png';
    }

    public function getInitials(): string
    {
        $first = strtoupper(substr($this->first_name ?? '', 0, 1));
        $last = strtoupper(substr($this->last_name ?? '', 0, 1));
        $initials = $first . $last;
        return !empty($initials) ? $initials : 'ST';
    }

    public function isOnline(): bool
    {
        if (!$this->last_seen) return false;
        return (time() - strtotime($this->last_seen)) < 120;
    }
}
