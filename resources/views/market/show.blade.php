@extends('layout')
@section('title', $listing->title)
@section('content')
<div class="site-wrap page-content">
    <a class="back-link" href="{{ route('listings.index') }}"><x-icon name="back" /> Quay lại</a>
    <div class="detail-grid">
        <section class="gallery" aria-label="Ảnh sản phẩm">
            @if ($listing->imageUrl())
                <img class="gallery-main" id="gallery-main" src="{{ $listing->imageUrl() }}" alt="{{ $listing->title }}" width="550" height="430">
                @if (count($listing->images) > 1)
                    <div class="gallery-thumbs">
                        @foreach ($listing->images as $index => $image)
                            <a href="{{ $listing->imageUrl($index) }}" data-gallery aria-label="Xem ảnh {{ $index + 1 }}" @if ($loop->first) aria-current="true" @endif>
                                <img src="{{ $listing->imageUrl($index) }}" alt="" width="90" height="74" loading="lazy">
                            </a>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="image-placeholder gallery-main"><x-icon name="camera" /></div>
            @endif
        </section>
        <section class="detail-info">
            <h1>{{ $listing->title }}</h1>
            <div class="detail-price"><strong>{{ $listing->priceLabel() }}</strong><span @class(['pill', 'pill-closed' => $listing->closed_at])>{{ $listing->closed_at ? 'Đã đóng' : 'Còn hàng' }}</span></div>
            <p class="detail-region"><x-icon name="pin" /> {{ $listing->region }}</p>
            <h2>Mô tả sản phẩm</h2>
            <p class="preserve">{{ $listing->description }}</p>
            @if ($listing->swap_for)<p><strong>Mong muốn đổi</strong> {{ $listing->swap_for }}</p>@endif
            <div class="detail-facts">
                <div><x-icon name="check" /><dl><dt>Tình trạng</dt><dd>{{ config('marketplace.conditions')[$listing->condition] }}</dd></dl></div>
                <div><x-icon name="tag" /><dl><dt>Hình thức</dt><dd>{{ config('marketplace.types')[$listing->type][0] }}</dd></dl></div>
                <div><x-icon name="user" /><dl><dt>Người đăng</dt><dd>{{ $listing->user->name }}</dd></dl></div>
            </div>
            <div class="detail-actions" id="luu">
                @if (auth()->id() === $listing->user_id)
                    <form method="post" action="{{ route('listings.status', $listing) }}">
                        @csrf @method('PATCH')
                        <button name="status" value="{{ $listing->closed_at ? 'open' : 'closed' }}" class="btn btn-gold">{{ $listing->closed_at ? 'Mở lại tin' : 'Đóng tin' }}</button>
                    </form>
                @elseif (!$listing->closed_at)
                    @auth
                        <a class="btn btn-gold" href="#lien-he"><x-icon name="chat" /> Nhắn tin</a>
                    @else
                        <a class="btn btn-gold" href="{{ route('listings.intent', [$listing, 'lien-he']) }}"><x-icon name="chat" /> Nhắn tin</a>
                    @endauth
                @endif
                @include('market.save', ['compact' => false])
            </div>
            @auth
                @if (!$listing->closed_at && auth()->id() !== $listing->user_id)
                    <form id="lien-he" class="contact-form" method="post" action="{{ route('messages.start', $listing) }}">
                        @csrf
                        <x-errors />
                        <label class="form-label" for="contact-body">Nhắn tin cho {{ $listing->user->name }}</label>
                        <textarea class="form-control" id="contact-body" name="body" rows="2" maxlength="2000" required placeholder="Bạn còn sản phẩm này không?">{{ old('body') }}</textarea>
                        <button class="btn btn-gold" type="submit"><x-icon name="send" /> Gửi tin nhắn</button>
                    </form>
                @endif
            @endauth
        </section>
    </div>
</div>
@endsection
