<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $authUser = $request->user();
        $isAdmin = $this->isAdmin($authUser);
        $perPage = (int) $request->integer('per_page', 20);
        $perPage = max(1, min($perPage, 100));

        $query = Conversation::query()
            ->with(['user:id,first_name,last_name,email'])
            ->withCount([
                'messages as unread_count' => function ($query) use ($isAdmin): void {
                    $query->where('is_read', false)
                        ->where('sender_type', $isAdmin ? 'user' : 'admin');
                },
            ])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id');

        if (! $isAdmin) {
            $query->where('user_id', $this->resolveUserId($request));
        }

        return response()->json($query->paginate($perPage));
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $conversation = Conversation::query()
            ->with(['user:id,first_name,last_name,email'])
            ->findOrFail($id);

        $this->authorizeConversationAccess($request, $conversation);

        $messages = $conversation->messages()
            ->orderByDesc('id')
            ->paginate(max(1, min((int) $request->integer('per_page', 30), 100)));

        return response()->json([
            'conversation' => $conversation,
            'messages' => $messages,
        ]);
    }

    public function createOrGet(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $authUser = $request->user();
        $isAdmin = $this->isAdmin($authUser);

        $targetUserId = $isAdmin
            ? (int) ($request->input('user_id') ?? 0)
            : $this->resolveUserId($request);

        if ($targetUserId <= 0) {
            return response()->json(['message' => 'user_id is required for admins.'], 422);
        }

        User::query()->findOrFail($targetUserId);

        $conversation = Conversation::query()->firstOrCreate(
            ['user_id' => $targetUserId]
        );

        return response()->json([
            'conversation' => $conversation,
        ], 201);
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
