<?php

namespace App\Services;

use App\Models\Profile;

class ProfileService
{
    private const AVATAR_COLORS = [
        '#4F46E5', // Indigo
        '#0D9488', // Teal
        '#D97706', // Amber
        '#E11D48', // Rose
        '#7C3AED', // Violet
        '#2563EB', // Blue
        '#059669', // Emerald
        '#DB2777', // Pink
        '#EA580C', // Orange
        '#0284C7', // Sky
    ];

    public function findByUserId(string $userId): ?Profile
    {
        return Profile::query()->find($userId);
    }

    public function createForUser(string $userId, string $username): Profile
    {
        $color = self::AVATAR_COLORS[array_rand(self::AVATAR_COLORS)];

        return Profile::query()->create([
            'id' => $userId,
            'username' => $username,
            'avatar_color' => $color,
            'role' => 'user',
            'is_banned' => false,
        ]);
    }
}
