<?php

namespace App\Core;

class Auth
{
    public static function check(): bool
    {
        return Session::has('auth_user');
    }

    public static function user(): ?array
    {
        return Session::get('auth_user');
    }

    public static function login(array $user): void
    {
        Session::regenerate();
        Session::set('auth_user', $user);
        Session::set('auth_last_activity', time());
    }

    public static function logout(): void
    {
        Session::remove('auth_user');
        Session::remove('auth_last_activity');
        Session::regenerate();
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            header('Location: /login');
            exit;
        }

        self::enforceIdleTimeout();
    }

    public static function requireRole(array|string $roles): void
    {
        self::requireAuth();

        $roles = is_array($roles) ? $roles : [$roles];
        $user = self::user();

        if (!$user || !in_array($user['role_name'] ?? '', $roles, true)) {
            http_response_code(403);
            exit('Forbidden');
        }
    }

    public static function requireAnyRole(array $roles): void
    {
        self::requireRole($roles);
    }

    private static function enforceIdleTimeout(): void
    {
        $lastActivity = (int) Session::get('auth_last_activity', 0);
        $timeoutSeconds = 60 * 60 * 2; // 2 hours

        if ($lastActivity > 0 && (time() - $lastActivity) > $timeoutSeconds) {
            self::logout();
            header('Location: /login');
            exit;
        }

        Session::set('auth_last_activity', time());
    }
}