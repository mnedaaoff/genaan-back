@extends('admin.layout', [
    'title'             => 'Support Chats — Gardentic Admin',
    'searchPlaceholder' => 'Search conversations...',
])

@section('content')

{{-- Page header --}}
<div class="mb-7">
    <h2 class="text-2xl font-extrabold text-brand font-header tracking-tight">Support Chats</h2>
    <p class="text-sm text-gray-400 mt-1">Real-time conversations with your customers.</p>
</div>

<div class="overflow-x-auto rounded-3xl bg-white shadow-sm ring-1 ring-[#edf0eb]">
    <table class="min-w-full text-left">
        <thead class="text-xs font-bold text-gray-400 uppercase tracking-wider border-b border-[#edf0eb]">
            <tr>
                <th class="px-6 py-4">Customer</th>
                <th class="px-6 py-4">Last Message</th>
                <th class="px-6 py-4">Last Activity</th>
                <th class="px-6 py-4">Unread</th>
                <th class="px-6 py-4 text-right">Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse($conversations as $conversation)
            @php $hasUnread = $conversation->unread_count > 0; @endphp
            <tr class="border-b border-[#f7f9f7] hover:bg-[#fafcfa] transition-colors {{ $hasUnread ? 'bg-brand-light/30' : '' }}">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-brand-light text-brand flex items-center justify-center text-sm font-bold shrink-0 relative">
                            {{ strtoupper(substr($conversation->user->first_name ?? $conversation->user->email ?? 'G', 0, 1)) }}
                            @if($hasUnread)
                                <span class="absolute -top-0.5 -right-0.5 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
                            @endif
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">
                                {{ trim(($conversation->user->first_name ?? '').' '.($conversation->user->last_name ?? '')) ?: ($conversation->user->email ?? 'Unknown') }}
                            </p>
                            <p class="text-xs text-gray-400">{{ $conversation->user->email ?? '' }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500 max-w-xs">
                    <span class="truncate block">{{ \Illuminate\Support\Str::limit($conversation->last_message, 65) ?: 'No messages yet.' }}</span>
                </td>
                <td class="px-6 py-4 text-xs text-gray-400 font-medium">
                    {{ $conversation->last_message_at ? \Carbon\Carbon::parse($conversation->last_message_at)->diffForHumans() : '—' }}
                </td>
                <td class="px-6 py-4">
                    @if($hasUnread)
                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-green-500 text-white text-[11px] font-bold">
                            {{ $conversation->unread_count }}
                        </span>
                    @else
                        <span class="text-xs text-gray-300 font-bold">—</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.chats.show', $conversation) }}"
                       class="inline-flex items-center gap-1.5 text-xs font-bold {{ $hasUnread ? 'text-brand' : 'text-gray-500' }} hover:underline">
                        <span class="material-symbols-outlined" style="font-size:14px">open_in_new</span>
                        Open Chat
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="px-6 py-16 text-center text-sm text-gray-400">
                    No support conversations yet.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-5">{{ $conversations->links() }}</div>

@endsection
