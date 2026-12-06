<?php

declare(strict_types=1);

namespace core;

use app\models\User;

/**
 * NexaPHP Framework Core - Authentication Service
 * ---
 * WARNING: DO NOT MODIFY THIS FILE.
 * Handles user login, logout, and session state.
 * ---
 */
class Auth
{
    private static $user = null;

    public static function attempt(string $email, string $password, string $type = 'user'): bool
    {
        $class = match ($type) {
            'agent' => \app\models\Agent::class,
            'admin' => \app\models\Admin::class,
            default => \app\models\User::class,
        };

        $user = $class::findOne(['email' => $email]);
        if (!$user) {
            return false;
        }

        if (password_verify($password, $user->password)) {
            return self::login($user, $type);
        }

        return false;
    }

    public static function login($user, string $type = 'user'): bool
    {
        self::$user = $user;
        Application::$app->session->set('user_id', $user->id);
        Application::$app->session->set('user_type', $type);
        return true;
    }

    public static function logout(): void
    {
        self::$user = null;
        Application::$app->session->remove('user_id');
        Application::$app->session->remove('user_type');
    }

    public static function isGuest(): bool
    {
        return !self::user();
    }

    public static function user()
    {
        if (self::$user !== null) {
            return self::$user;
        }

        $userId = Application::$app->session->get('user_id');
        $userType = Application::$app->session->get('user_type');
        
        if ($userId && $userType) {
            $class = match ($userType) {
                'agent' => \app\models\Agent::class,
                'admin' => \app\models\Admin::class,
                default => \app\models\User::class,
            };
            self::$user = $class::findOne(['id' => $userId]);
        }

        return self::$user;
    }

    public static function type(): ?string
    {
        return Application::$app->session->get('user_type');
    }
}
