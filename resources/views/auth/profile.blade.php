@extends('layout')
@section('title', 'Tài khoản')
@section('content')
<div class="site-wrap account-grid">
    <nav class="account-nav category-list" aria-label="Tài khoản">
        <a href="{{ route('account') }}" class="selected"><x-icon name="user" /> Thông tin cá nhân</a>
        <a href="{{ route('listings.mine') }}"><x-icon name="tag" /> Tin đăng của tôi</a>
        <a href="{{ route('listings.saved') }}"><x-icon name="heart" /> Yêu thích</a>
        <form method="post" action="{{ route('logout') }}">@csrf <button type="submit" class="plain-link"><x-icon name="back" /> Đăng xuất</button></form>
    </nav>
    <section>
        <div class="profile-hero">
            <div class="avatar avatar-large">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
            <div><h1>{{ $user->name }}</h1><div class="profile-stats">
                <a href="{{ route('listings.mine') }}"><strong>{{ $user->listings_count }}</strong><span>Tin đăng</span></a>
                <a href="{{ route('listings.saved') }}"><strong>{{ $user->saved_listings_count }}</strong><span>Tin đã lưu</span></a>
            </div></div>
        </div>
        <div class="profile-info">
            <h2>Thông tin cá nhân</h2>
            <x-errors />
            <form class="post-fields" method="post" action="{{ route('account.update') }}">
                @csrf @method('PATCH')
                <div class="field-pair">
                    <div><label class="form-label" for="name">Họ và tên</label><input class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="80" required></div>
                    <div><label class="form-label" for="school">Trường học</label><input class="form-control" id="school" name="school" value="{{ old('school', $user->school) }}" maxlength="150"></div>
                </div>
                <div><strong>Email</strong><div class="muted">{{ $user->email }}</div></div>
                <button class="btn btn-gold profile-submit" type="submit">Lưu thay đổi</button>
            </form>
        </div>
    </section>
</div>
@endsection
