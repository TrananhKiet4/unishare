@extends('layout')
@section('title', 'Tin nhắn')
@section('content')
<div class="site-wrap chat-layout">
    @include('messages.sidebar')
    <div class="empty-state chat-empty"><x-icon name="chat" /><h2>{{ $conversations->isEmpty() ? 'Bắt đầu cuộc trò chuyện' : 'Chọn một cuộc trò chuyện' }}</h2>
        @if ($conversations->isEmpty())<a class="btn btn-gold" href="{{ route('listings.index') }}">Khám phá sản phẩm</a>@endif
    </div>
</div>
@endsection
