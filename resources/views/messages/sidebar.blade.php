<aside class="chat-sidebar">
    <h1>Tin nhắn</h1>
    @forelse ($conversations as $thread)
        @php($person = $thread->otherParticipant(auth()->user()))
        <a @class(['thread-link', 'selected' => isset($conversation) && $conversation->is($thread)]) href="{{ route('messages.show', $thread) }}">
            <span class="avatar">{{ mb_strtoupper(mb_substr($person->name, 0, 1)) }}</span>
            <span class="thread-copy"><strong>{{ $person->name }}</strong><small>{{ $thread->latestMessage?->body ?? $thread->listing->title }}</small></span>
            @if ($thread->latestMessage && $thread->latestMessage->sender_id !== auth()->id() && !$thread->latestMessage->read_at)<span class="unread-dot" aria-label="Chưa đọc"></span>@endif
        </a>
    @empty
        <p class="muted">Bạn chưa có cuộc trò chuyện nào.</p>
    @endforelse
    {{ $conversations->links() }}
</aside>
