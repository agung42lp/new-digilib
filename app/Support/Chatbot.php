<?php

namespace App\Support;

use App\Models\User;

class Chatbot
{
    /** Apakah chatbot menyala untuk user ini (saklar utama + daftar role). */
    public static function enabledFor(?User $user): bool
    {
        if (!$user || !config('chatbot.enabled')) {
            return false;
        }

        return in_array(strtolower((string) $user->role), config('chatbot.roles', []), true);
    }

    public static function isStaff(User $user): bool
    {
        return in_array($user->role, ['admin', 'petugas'], true);
    }
}
