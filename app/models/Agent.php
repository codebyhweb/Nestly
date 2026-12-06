<?php

namespace app\models;

use core\DbModel;

/**
 * @property string|null $profile_image
 * @property string|null $uuid
 */
class Agent extends DbModel
{
    public ?string $uuid = null;
    public string $email = '';
    public string $password = '';
    public string $first_name = '';
    public string $last_name = '';
    public string $phone = '';
    public string $username = '';
    public string $company_name = '';
    public ?string $business_name = null;
    public ?string $bio = null;
    public ?string $profile_image = null;
    public int $is_verified = 0;
    public string $verification_status = 'pending';
    public int $status = 1;
    public string $confirmPassword = '';
    public ?string $otp_code = null;
    public ?string $otp_expires_at = null;
    public ?string $verification_token = null;
    public ?string $email_verified_at = null;
    public ?string $reset_password_token = null;
    public ?string $reset_token_expires_at = null;
    public ?string $last_seen = null;
    public ?string $notification_preferences = null;

    public static function tableName(): string
    {
        return 'agents';
    }

    public function attributes(): array
    {
        return [
            'uuid', 'email', 'username', 'password', 'first_name', 'last_name', 
            'phone', 'company_name', 'business_name', 'bio', 'profile_image', 
            'is_verified', 'verification_status', 'status', 'verification_token', 
            'email_verified_at', 'reset_password_token', 'reset_token_expires_at', 
            'otp_code', 'otp_expires_at', 'last_seen', 'notification_preferences'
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
            'company_name' => [self::RULE_REQUIRED],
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
        return $this->first_name . ' ' . $this->last_name . ' (' . ($this->business_name ?: $this->company_name) . ')';
    }

    public function getAverageRating(): float
    {
        $db = \core\Application::$app->db;
        $stmt = $db->pdo->prepare("SELECT AVG(rating) FROM agent_reviews WHERE agent_id = ?");
        $stmt->execute([$this->id]);
        $avg = $stmt->fetchColumn();
        return $avg ? (float)round($avg, 1) : 0.0;
    }

    public function getReviewCount(): int
    {
        $db = \core\Application::$app->db;
        $stmt = $db->pdo->prepare("SELECT COUNT(*) FROM agent_reviews WHERE agent_id = ?");
        $stmt->execute([$this->id]);
        return (int)$stmt->fetchColumn();
    }

    public function getAvatar(): string
    {
        return $this->profile_image ? '/public/uploads/' . $this->profile_image : '/assets/images/avatars/male-agent.png';
    }

    public function getInitials(): string
    {
        $first = strtoupper(substr($this->first_name ?? '', 0, 1));
        $last = strtoupper(substr($this->last_name ?? '', 0, 1));
        $initials = $first . $last;
        return !empty($initials) ? $initials : 'AG';
    }

    public function isOnline(): bool
    {
        if (!$this->last_seen) return false;
        return (time() - strtotime($this->last_seen)) < 120;
    }
}
