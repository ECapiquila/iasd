<?php

namespace App\Policies;

use Core\Auth;

class RolePolicy
{
    public static function hasPermission(string $permission): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }
        if ($user['role'] === 'admin') {
            return true;
        }
        $permissions = $user['permissions'] ?? [];
        return in_array($permission, $permissions, true);
    }
}
