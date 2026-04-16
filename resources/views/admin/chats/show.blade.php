@extends('admin.layout', [
    'title' => 'Chat #' . $conversation->id . ' — Gardentic Admin',
    'searchPlaceholder' => 'Search...',
])

@section('content')

{{-- Breadcrumb --}}
<div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
    <a href="{{ route('admin.chats.index') }}" class="hover:text-brand font-medium transition-colors">Support Chats</a>
    <span class="material-symbols-outlined" style="font-size:16px">chevron_right</span>
    <span class="font-semibold text-gray-700">Conversation #{{ $conversation->id }}</span>
</div>

<div class="max-w-4xl mx-auto">
    <div class="rounded-3xl bg-white shadow-sm ring-1 ring-[#edf0eb] overflow-hidden flex flex-col" style="min-height: 620px;">

        {{-- Chat header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-[#f0f2ee] bg-[#fafcfa]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-brand-light text-brand flex items-center justify-center font-bold text-sm shrink-0">
                    {{ strtoupper(substr($conversation->user->first_name ?? $conversation->user->email ?? 'G', 0, 1)) }}
                </div>
                <div>
                    <p class="text-sm font-bold text-gray-800">
                        {{ trim(($conversation->user->first_name ?? '').' '.($conversation->user->last_name ?? '')) ?: 'Guest Customer' }}
                    </p>
                    <p class="text-xs text-gray-400">{{ $conversation->user->email ?? '' }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.chats.markRead', $conversation) }}">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 h-9 rounded-full border border-[#dce2da] px-4 text-xs font-bold text-gray-500 hover:bg-brand-light hover:text-brand hover:border-brand/20 transition-all">
                    <span class="material-symbols-outlined" style="font-size:14px">done_all</span>
                    Mark all read
                </button>
            </form>
        </div>

        {{-- Messages area --}}
        <div id="chat-messages" class="flex-1 overflow-y-auto px-6 py-5 space-y-4 bg-[#f8faf7]" style="max-height: 440px;">
            @php
                // Show oldest first
                $ordered = $messages->getCollection()->reverse()->values();
            @endphp
            @forelse($ordered as $message)
                @php $isAdmin = $message->sender_type === 'admin'; @endphp
                <div class="flex {{ $isAdmin ? 'justify-end' : 'justify-start' }}">
                    @if(!$isAdmin)
                        <div class="w-7 h-7 rounded-full bg-brand-light text-brand flex items-center justify-center text-xs font-bold shrink-0 mr-2 mt-1">
                            {{ strtoupper(substr($conversation->user->first_name ?? 'C', 0, 1)) }}
                        </div>
                    @endif
                    <div class="max-w-[75%]">
                        <div class="rounded-2xl px-4 py-3 text-sm
                            {{ $isAdmin
                                ? 'bg-brand text-white rounded-br-sm'
                                : 'bg-white text-gray-800 ring-1 ring-[#e8ede6] rounded-bl-sm' }}">
                            <p class="leading-relaxed">{{ $message->message }}</p>
                        </div>
                        <p class="text-[11px] mt-1 {{ $isAdmin ? 'text-right text-gray-400' : 'text-gray-400' }}">
                            {{ $message->created_at?->format('M d, h:i A') }}
                            @if($isAdmin)
                                · You
                            @endif
                        </p>
                    </div>
                </div>
            @empty
                <div class="flex items-center justify-center h-32 text-sm text-gray-400">
                    No messages yet. Start the conversation below.
                </div>
            @endforelse
        </div>

        {{-- Pagination for older messages --}}
        @if($messages->hasPages())
            <div class="px-6 py-2 border-t border-[#f0f2ee] text-center text-xs text-gray-400">
                {{ $messages->links() }}
            </div>
        @endif

        {{-- Reply form --}}
        <div class="px-6 py-4 border-t border-[#f0f2ee] bg-white">
            <form method="POST" action="{{ route('admin.chats.send', $conversation) }}"
                  class="flex items-end gap-3">
                @csrf
                <div class="flex-1">
                    <textarea name="message" id="reply-message" required rows="2"
                              placeholder="Type your reply..."
                              class="w-full rounded-2xl border border-[#dde3db] px-4 py-3 text-sm font-medium resize-none focus:border-brand/40 focus:ring-4 focus:ring-brand/5 focus:outline-none transition-all"></textarea>
                </div>
                <button type="submit"
                        class="h-11 rounded-2xl bg-brand px-5 text-sm font-bold text-white hover:bg-[#003a0b] transition-colors inline-flex items-center gap-2 shrink-0">
                    <span class="material-symbols-outlined" style="font-size:16px">send</span>
                    Send
                </button>
            </form>
        </div>

    </div>

    <div class="mt-4">
        <a href="{{ route('admin.chats.index') }}"
           class="inline-flex items-center gap-2 text-sm font-semibold text-gray-400 hover:text-brand transition-colors">
            <span class="material-symbols-outlined" style="font-size:18px">arrow_back</span>
            Back to Chats
        </a>
    </div>
</div>

<script>
    // Auto-scroll to bottom of messages
    const chat = document.getElementById('chat-messages');
    if (chat) chat.scrollTop = chat.scrollHeight;
</script>

@endsection
