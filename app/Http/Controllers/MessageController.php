<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MessageController extends Controller
{
    public function index(Request $request, int $conversationId): JsonResponse
    {
        $conversation = Conversation::query()->findOrFail($conversationId);
        $this->authorizeConversationAccess($request, $conversation);

        $perPage = max(1, min((int) $request->integer('per_page', 30), 100));
        $messages = Message::query()
            ->where('conversation_id', $conversationId)
            ->orderByDesc('id')
            ->paginate($perPage);

        return response()->json($messages);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'conversation_id' => ['nullable', 'integer', 'exists:conversations,id'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'sender_type' => ['required', 'in:user,admin'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $authUser = $request->user();
        $isAdmin = $this->isAdmin($authUser);
        if ($data['sender_type'] === 'admin' && ! $isAdmin) {
            return response()->json(['message' => 'Only admins can send admin messages.'], 403);
        }

        $conversation = $this->resolveConversationForStore($request, $data, $isAdmin);
        $this->authorizeConversationAccess($request, $conversation);

        $message = Message::query()->create([
            'conversation_id' => $conversation->id,
            'sender_id' => $authUser?->id,
            'sender_type' => $data['sender_type'],
            'message' => $data['message'],
            'is_read' => false,
        ]);

        $conversation->forceFill([
            'last_message' => $data['message'],
            'last_message_at' => Carbon::now(),
        ])->save();

        return response()->json([
            'message' => $message,
            'conversation' => $conversation->fresh(),
        ], 201);
    }

    public function markAsRead(Request $request): JsonResponse
    {
        $data = $request->validate([
            'conversation_id' => ['required', 'integer', 'exists:conversations,id'],
            'message_ids' => ['nullable', 'array'],
            'message_ids.*' => ['integer', 'exists:messages,id'],
        ]);

        $conversation = Conversation::query()->findOrFail((int) $data['conversation_id']);
        $this->authorizeConversationAccess($request, $conversation);

        $readerType = $this->isAdmin($request->user()) ? 'admin' : 'user';
        $otherSide = $readerType === 'admin' ? 'user' : 'admin';

        $query = Message::query()
            ->where('conversation_id', $conversation->id)
            ->where('sender_type', $otherSide)
            ->where('is_read', false);

        if (! empty($data['message_ids'])) {
            $query->whereIn('id', $data['message_ids']);
        }

        $updated = $query->update([
            'is_read' => true,
            'read_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        return response()->json([
            'updated_count' => $updated,
        ]);
    }

    private function resolveConversationForStore(Request $request, array $data, bool $isAdmin): Conversation
    {
        if (! empty($data['conversation_id'])) {
            return Conversation::query()->findOrFail((int) $data['conversation_id']);
        }

        if (($data['sender_type'] ?? 'user') === 'user') {
            $targetUserId = $this->resolveUserId($request);
        } else {
            $targetUserId = $isAdmin ? (int) ($data['user_id'] ?? 0) : 0;
            if ($targetUserId <= 0) {
                abort(422, 'Admin message requires user_id when conversation_id is missing.');
            }
            User::query()->findOrFail($targetUserId);
        }

        return Conversation::query()->firstOrCreate(['user_id' => $targetUserId]);
    }

    private function resolveUserId(Request $request): int
    {
        $authId = $request->user()?->id;
        if ($authId !== null) {
            return (int) $authId;
        }

        $userId = (int) $request->input('user_id', 0);
        if ($userId <= 0) {
            abort(401, 'Authenticated user is required.');
        }

        return $userId;
    }

    private function authorizeConversationAccess(Request $request, Conversation $conversation): void
    {
        if ($this->isAdmin($request->user())) {
            return;
        }

        if ((int) $conversation->user_id !== $this->resolveUserId($request)) {
            abort(403, 'You are not allowed to access this conversation.');
        }
    }

    private function isAdmin(?User $user): bool
    {
        if ($user === null) {
            return false;
        }

        return $user->roles()->where('name', 'admin')->exists();
    }
}
