<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SupportChatController extends Controller
{
    public function index(): View
    {
        $conversations = Conversation::query()
            ->with('user:id,first_name,last_name,email')
            ->withCount([
                'messages as unread_count' => fn ($query) => $query
                    ->where('sender_type', 'user')
                    ->where('is_read', false),
            ])
            ->orderByDesc('last_message_at')
            ->paginate(20);

        return view('admin.chats.index', compact('conversations'));
    }

    public function show(Conversation $conversation): View
    {
        $conversation->load('user:id,first_name,last_name,email');

        Message::query()
            ->where('conversation_id', $conversation->id)
            ->where('sender_type', 'user')
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

        $messages = $conversation->messages()
            ->orderByDesc('id')
            ->paginate(30);

        return view('admin.chats.show', [
            'conversation' => $conversation,
            'messages' => $messages,
        ]);
    }

    public function send(Request $request, Conversation $conversation): RedirectResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        Message::query()->create([
            'conversation_id' => $conversation->id,
            'sender_id' => $request->user()?->id,
            'sender_type' => 'admin',
            'message' => $data['message'],
            'is_read' => false,
        ]);

        $conversation->update([
            'last_message' => $data['message'],
            'last_message_at' => Carbon::now(),
        ]);

        return redirect()->route('admin.chats.show', $conversation)->with('status', 'Reply sent.');
    }

    public function markRead(Conversation $conversation): RedirectResponse
    {
        Message::query()
            ->where('conversation_id', $conversation->id)
            ->where('sender_type', 'user')
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

        return redirect()->route('admin.chats.show', $conversation)->with('status', 'Messages marked as read.');
    }
}
