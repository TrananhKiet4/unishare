@extends('layout')
@section('title', 'Cuộc trò chuyện')
@section('content')
@php($person = $conversation->otherParticipant(auth()->user()))
<div class="site-wrap chat-layout chat-open">
    @include('messages.sidebar')
    <section class="chat-main" aria-label="Cuộc trò chuyện với {{ $person->name }}">
        <div class="chat-head">
            <a href="{{ route('messages.index') }}" class="back-link" aria-label="Về hộp thư"><x-icon name="back" /></a>
            <span class="avatar">{{ mb_strtoupper(mb_substr($person->name, 0, 1)) }}</span>
            <div>
                <h2>{{ $person->name }}</h2>
                @if ($conversation->listing->trashed())
                    <span class="muted">Tin đăng đã được gỡ</span>
                @else
                    <a class="text-link" href="{{ route('listings.show', $conversation->listing) }}">{{ $conversation->listing->title }}</a>
                @endif
            </div>
        </div>
        <div class="chat-messages" data-chat-log>
            @if ($messages->hasPages()){{ $messages->links() }}@endif
            @foreach ($messages->reverse() as $message)
                <div @class(['chat-message', 'mine' => $message->sender_id === auth()->id()])>
                    <div class="chat-bubble">{{ $message->body }}</div>
                    <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('H:i · d/m') }}</time>
                </div>
            @endforeach
        </div>
        <x-errors />
        <form class="chat-compose" method="post" action="{{ route('messages.reply', $conversation) }}">
            @csrf
            <textarea class="form-control" name="body" rows="1" maxlength="2000" required placeholder="Nhập tin nhắn..." aria-label="Nội dung tin nhắn">{{ old('body') }}</textarea>
            <button class="btn btn-gold" type="submit" aria-label="Gửi tin nhắn"><x-icon name="send" /></button>
        </form>
    </section>
</div>
@endsection
