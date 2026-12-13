@extends('layout')
@section('title', 'Tin đăng của tôi')
@section('content')
<div class="site-wrap page-content">
    <div class="section-heading"><h1>Tin đăng của tôi</h1><a class="btn btn-gold" href="{{ route('listings.create') }}"><x-icon name="plus" /> Đăng tin</a></div>
    @forelse ($listings as $listing)
        <article class="list-row">
            <div><a href="{{ route('listings.show', $listing) }}"><strong>{{ $listing->title }}</strong></a><div class="muted">{{ $listing->priceLabel() }} · {{ $listing->region }}</div></div>
            <span @class(['pill', 'pill-closed' => $listing->closed_at])>{{ $listing->closed_at ? 'Đã đóng' : 'Đang hiển thị' }}</span>
            <form method="post" action="{{ route('listings.status', $listing) }}">@csrf @method('PATCH')
                <button class="btn btn-outline-gold" name="status" value="{{ $listing->closed_at ? 'open' : 'closed' }}">{{ $listing->closed_at ? 'Mở lại tin' : 'Đóng tin' }}</button>
            </form>
        </article>
    @empty
        <div class="empty-state"><x-icon name="tag" /><h2>Bạn chưa có tin đăng</h2></div>
    @endforelse
    {{ $listings->links() }}
</div>
@endsection
