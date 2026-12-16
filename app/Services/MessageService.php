<?php

namespace App\Services;

use App\Models\Message;
use App\Models\Profile;
use App\Models\Room;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\RateLimiter;

class MessageService
{
    /**
     * Fetch messages oldest-first with cursor pagination via ?before={messageId}.
     *
     * @return array{messages: array<int, array<string, mixed>>, has_more: bool}
     */
    public function getMessages(Room $room, ?int $beforeId = null, int $limit = 30): array
    {
        $limit = max(1, min($limit, 50));

        $query = Message::query()
            ->where('room_id', $room->id)
            ->whereNull('deleted_at')
            ->with('profile:id,avatar_color')
            ->orderByDesc('id');

        if ($beforeId !== null && $beforeId > 0) {
            $query->where('id', '<', $beforeId);
        }

        $rows = $query->limit($limit + 1)->get();
        $hasMore = $rows->count() > $limit;

        $messages = $rows
            ->take($limit)
            ->reverse()
            ->values()
            ->map(fn (Message $message) => $this->formatMessage($message))
            ->all();

        return [
            'messages' => $messages,
            'has_more' => $hasMore,
        ];
    }

    /**
     * Validate profile, ban status, and rate limits, then save a new message.
     *
     * @return array<string, mixed>
     */
    public function createMessage(Room $room, string $userId, string $text): array
    {
        $profile = Profile::query()->find($userId);

        if (! $profile) {
            throw new HttpResponseException(response()->json([
                'message' => 'Please pick a username before sending messages.',
            ], 403));
        }

        if ($profile->is_banned) {
            throw new HttpResponseException(response()->json([
                'message' => 'Your account has been banned from sending messages.',
            ], 403));
        }

        $secondKey = 'chat-send-sec:'.$userId;
        $minuteKey = 'chat-send-min:'.$userId;

        if (RateLimiter::tooManyAttempts($secondKey, 1)) {
            throw new HttpResponseException(response()->json([
                'message' => 'Slow down! You can send 1 message per second.',
            ], 429));
        }

        if (RateLimiter::tooManyAttempts($minuteKey, 30)) {
            $seconds = RateLimiter::availableIn($minuteKey);
            throw new HttpResponseException(response()->json([
                'message' => "You've reached the limit of 30 messages per minute. Try again in {$seconds}s.",
            ], 429));
        }

        RateLimiter::hit($secondKey, 1);
        RateLimiter::hit($minuteKey, 60);

        $message = Message::query()->create([
            'room_id' => $room->id,
            'user_id' => $profile->id,
            'username' => $profile->username,
            'text' => $text,
        ]);

        $message->setRelation('profile', $profile);

        return $this->formatMessage($message);
    }

    /**
     * @return array<string, mixed>
     */
    public function formatMessage(Message $message): array
    {
        return [
            'id' => $message->id,
            'room_id' => $message->room_id,
            'user_id' => $message->user_id,
            'username' => $message->username,
            'avatar_color' => $message->profile?->avatar_color ?? '#4F46E5',
            'text' => $message->text,
            'created_at' => $message->created_at?->toIso8601String(),
        ];
    }
}
