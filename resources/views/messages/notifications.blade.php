@extends('layout')
@section('title', 'Thông báo')
@section('content')
<div class="site-wrap page-content">
    <div class="section-heading"><h1>Thông báo</h1><a class="btn btn-outline-gold" href="{{ route('messages.index') }}">Hộp thư</a></div>
    @forelse ($notifications as $message)
        <a class="list-row" href="{{ route('messages.show', $message->conversation) }}"><div><strong>{{ $message->sender->name }}</strong><span class="muted notification-copy">{{ \Illuminate\Support\Str::limit($message->body, 110) }}</span></div>
            <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('H:i · d/m') }}</time>
            @unless ($message->read_at)<span class="unread-dot" aria-label="Chưa đọc"></span>@endunless
        </a>
    @empty
        <div class="empty-state"><x-icon name="chat" /><h2>Chưa có thông báo</h2></div>
    @endforelse
    {{ $notifications->links() }}
</div>
@endsection
