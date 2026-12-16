<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\JsonResponse;

class RoomController extends Controller
{
    public function index(): JsonResponse
    {
        $rooms = Room::query()
            ->orderBy('id')
            ->get(['id', 'name', 'description']);

        return response()->json([
            'rooms' => $rooms,
        ]);
    }
}
