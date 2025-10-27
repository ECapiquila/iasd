<?php

namespace Core;

class Security
{
    public static function csrfToken(): string
    {
        Auth::startSession();
        $security = require __DIR__ . '/../config/security.php';
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function validateCsrf(string $token): bool
    {
        Auth::startSession();
        return hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }

    public static function sanitizeHtml(string $input): string
    {
        $input = preg_replace('#<(script|style|iframe|object)[^>]*>.*?</\1>#is', '', $input);
        return strip_tags($input, '<p><b><i><strong><em><u><a><ul><ol><li><br><span>');
    }

    public static function rateLimit(string $key, int $maxAttempts, int $decaySeconds): bool
    {
        Auth::startSession();
        $now = time();
        $bucket = $_SESSION['rate_limit'][$key] ?? ['attempts' => 0, 'expires_at' => $now + $decaySeconds];
        if ($bucket['expires_at'] < $now) {
            $bucket = ['attempts' => 0, 'expires_at' => $now + $decaySeconds];
        }
        $bucket['attempts']++;
        $_SESSION['rate_limit'][$key] = $bucket;
        return $bucket['attempts'] <= $maxAttempts;
    }

    public static function isUploadAllowed(string $type, string $extension): bool
    {
        $config = require __DIR__ . '/../config/security.php';
        $allowed = $config['allowed_uploads'][$type] ?? [];
        return in_array(strtolower($extension), $allowed, true);
    }
}
