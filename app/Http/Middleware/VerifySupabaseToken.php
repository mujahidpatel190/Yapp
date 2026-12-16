<?php

namespace App\Http\Middleware;

use App\Services\SupabaseAuthService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySupabaseToken
{
    public function __construct(
        private readonly SupabaseAuthService $supabaseAuth,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json([
                'message' => 'Missing authentication token.',
            ], 401);
        }

        $user = $this->supabaseAuth->verifyToken($token);

        if (! $user) {
            return response()->json([
                'message' => 'Invalid or expired authentication token.',
            ], 401);
        }

        // Attach verified Supabase user info (id, email) to the request
        $request->attributes->set('supabase_user', $user);

        return $next($request);
    }
}
