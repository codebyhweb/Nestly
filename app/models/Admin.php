<?php

namespace app\models;

use core\DbModel;

class Admin extends DbModel
{
    public int $id = 0;
    public ?string $uuid = null;
    public string $email = '';
    public string $password = '';
    public string $first_name = '';
    public string $last_name = '';
    public string $phone = '';
    public string $username = '';
    public string $role = 'admin';
    public int $status = 1;
    public ?string $profile_image = null;
    public string $confirmPassword = '';

    public ?string $reset_password_token = null;
    public ?string $reset_token_expires_at = null;
    public ?string $created_at = null;

    public static function tableName(): string
    {
        return 'admins';
    }

    public function attributes(): array
    {
        return [
            'uuid', 'email', 'username', 'password', 'first_name', 'last_name', 
            'phone', 'role', 'status', 'reset_password_token', 'reset_token_expires_at'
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
        return $this->first_name . ' ' . $this->last_name . ' [Admin]';
    }

    public function getAvatar(): string
    {
        return $this->profile_image ? '/public/uploads/' . $this->profile_image : '/assets/images/avatars/sarah-jenkins.png';
    }

    public function getInitials(): string
    {
        $first = strtoupper(substr($this->first_name ?? '', 0, 1));
        $last = strtoupper(substr($this->last_name ?? '', 0, 1));
        $initials = $first . $last;
        return !empty($initials) ? $initials : 'AD';
    }

    public function roles(): array
    {
        $db = \core\Application::$app->db;
        $stmt = $db->pdo->prepare("
            SELECT r.* FROM admin_roles r
            JOIN admin_user_roles ur ON ur.role_id = r.id
            WHERE ur.admin_id = ?
        ");
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(\PDO::FETCH_CLASS, AdminRole::class);
    }

    public function hasRole(string $roleName): bool
    {
        if ($this->role === $roleName) {
            return true;
        }

        $roles = $this->roles();
        foreach ($roles as $role) {
            if ($role->name === $roleName) {
                return true;
            }
        }
        return false;
    }

    public function hasPermission(string $permissionName): bool
    {
        if ($this->hasRole('super_admin')) {
            return true;
        }

        $db = \core\Application::$app->db;
        $stmt = $db->pdo->prepare("
            SELECT COUNT(*) FROM admin_permissions p
            JOIN admin_role_permissions rp ON rp.permission_id = p.id
            JOIN admin_user_roles ur ON ur.role_id = rp.role_id
            WHERE ur.admin_id = ? AND p.name = ?
        ");
        $stmt->execute([$this->id, $permissionName]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
