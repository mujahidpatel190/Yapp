<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProfileRequest;
use App\Services\ProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        private readonly ProfileService $profileService,
    ) {}

    public function showOnboarding(): View
    {
        return view('profile.onboarding');
    }

    public function show(Request $request): JsonResponse
    {
        $supabaseUser = $request->attributes->get('supabase_user');
        $profile = $this->profileService->findByUserId($supabaseUser['id']);

        return response()->json([
            'profile' => $profile,
        ]);
    }

    public function store(StoreProfileRequest $request): JsonResponse
    {
        $supabaseUser = $request->attributes->get('supabase_user');
        $userId = $supabaseUser['id'];

        $existing = $this->profileService->findByUserId($userId);
        if ($existing) {
            return response()->json([
                'message' => 'Profile already exists.',
                'profile' => $existing,
            ], 409);
        }

        // User ID always comes from the verified Supabase JWT, never the request body.
        $profile = $this->profileService->createForUser(
            $userId,
            $request->validated('username')
        );

        return response()->json([
            'profile' => $profile,
        ], 201);
    }
}
