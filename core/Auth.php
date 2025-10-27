<?php

namespace Core;

use App\Models\User;

class Auth
{
    public static function user(): ?array
    {
        self::startSession();
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function login(array $user): void
    {
        self::startSession();
        $_SESSION['user'] = $user;
    }

    public static function logout(): void
    {
        self::startSession();
        unset($_SESSION['user']);
    }

    public static function ensureRole(array $roles): void
    {
        $user = self::user();
        if (!$user || !in_array($user['role'], $roles, true)) {
            http_response_code(403);
            include __DIR__ . '/../app/views/errors/403.php';
            exit;
        }
    }

    public static function attempt(string $email, string $password): bool
    {
        $userModel = new User();
        $user = $userModel->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            self::login($user);
            return true;
        }
        return false;
    }

    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $security = require __DIR__ . '/../config/security.php';
            session_name($security['session_name']);
            session_start();
        }
    }
}
