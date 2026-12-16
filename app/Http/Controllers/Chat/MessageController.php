<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMessageRequest;
use App\Models\Room;
use App\Services\MessageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function __construct(
        private readonly MessageService $messageService,
    ) {}

    public function index(Request $request, Room $room): JsonResponse
    {
        $before = $request->query('before');
        $beforeId = is_numeric($before) ? (int) $before : null;
        $limit = is_numeric($request->query('limit')) ? (int) $request->query('limit') : 30;

        $result = $this->messageService->getMessages($room, $beforeId, $limit);

        return response()->json($result);
    }

    public function store(StoreMessageRequest $request, Room $room): JsonResponse
    {
        $supabaseUser = $request->attributes->get('supabase_user');

        $message = $this->messageService->createMessage(
            $room,
            $supabaseUser['id'],
            $request->validated('text')
        );

        return response()->json([
            'message' => $message,
        ], 201);
    }
}
