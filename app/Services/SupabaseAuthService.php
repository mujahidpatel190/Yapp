<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SupabaseAuthService
{
    /**
     * Verify a Supabase JWT access token via GET {SUPABASE_URL}/auth/v1/user.
     * Caches valid token lookups for 60 seconds to reduce network calls.
     *
     * @return array{id: string, email: string|null}|null
     */
    public function verifyToken(string $token): ?array
    {
        $supabaseUrl = rtrim((string) config('services.supabase.url'), '/');
        $anonKey = (string) config('services.supabase.anon_key');

        if ($supabaseUrl === '' || $anonKey === '') {
            return null;
        }

        $cacheKey = 'supabase_auth_user:'.hash('sha256', $token);

        $cached = Cache::get($cacheKey);
        if (is_array($cached) && isset($cached['id'])) {
            return $cached;
        }

        $response = Http::timeout(5)
            ->when(app()->isLocal(), fn ($http) => $http->withoutVerifying())
            ->withHeaders([
                'Authorization' => 'Bearer '.$token,
                'apikey' => $anonKey,
            ])
            ->get($supabaseUrl.'/auth/v1/user');

        if (! $response->successful()) {
            return null;
        }

        $data = $response->json();
        if (! is_array($data) || empty($data['id'])) {
            return null;
        }

        $user = [
            'id' => (string) $data['id'],
            'email' => isset($data['email']) ? (string) $data['email'] : null,
        ];

        Cache::put($cacheKey, $user, now()->addSeconds(60));

        return $user;
    }
}
