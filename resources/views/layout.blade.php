<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Trang chủ') | UniShare</title>
    <meta name="description" content="Cộng đồng mua bán, trao đổi và cho thuê đồ dùng sinh viên.">
    <link rel="icon" href="{{ asset('assets/brand.webp') }}" type="image/webp">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/unishare.css') }}?v={{ filemtime(public_path('assets/unishare.css')) }}">
    <script src="{{ asset('assets/unishare.js') }}?v={{ filemtime(public_path('assets/unishare.js')) }}" defer></script>
</head>
<body>
    <a class="skip-link" href="#main">Bỏ qua điều hướng</a>
    <header class="site-header">
        <nav class="site-wrap topbar" aria-label="Điều hướng chính">
            <a class="brand" href="{{ route('home') }}" aria-label="UniShare, trang chủ">
                <img src="{{ asset('assets/brand.webp') }}" alt="" width="44" height="44">
                <span>Uni<span class="gold">Share</span></span>
            </a>
            <button class="btn btn-outline-gold mobile-toggle" aria-expanded="false" aria-controls="main-nav" data-menu aria-label="Mở menu"><x-icon name="menu" /></button>
            <div class="nav-content" id="main-nav">
                <div class="nav-links">
                    <a @class(['active' => request()->routeIs('home')]) href="{{ route('home') }}">Trang chủ</a>
                    <a @class(['active' => request()->routeIs('listings.index', 'listings.show', 'listings.saved')]) href="{{ route('listings.index') }}">Khám phá</a>
                    <a @class(['active' => request()->routeIs('messages.*')]) href="{{ route('messages.index') }}">Tin nhắn</a>
                    <a @class(['active' => request()->routeIs('notifications')]) href="{{ route('notifications') }}">Thông báo</a>
                </div>
                <div class="nav-actions">
                    @auth
                        <a class="btn btn-gold btn-sm" href="{{ route('listings.create') }}"><x-icon name="plus" /> Đăng tin</a>
                        <a class="account-link" title="Tài khoản" href="{{ route('account') }}"><span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span><x-icon name="chevron" /></a>
                    @else
                        <a class="nav-login" href="{{ route('login') }}">Đăng nhập</a>
                        <a class="btn btn-gold btn-sm" href="{{ route('register') }}">Đăng ký</a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>
    <main id="main">
        @if (session('status'))
            <div class="site-wrap"><p class="alert alert-success flash" role="status">{{ session('status') }}</p></div>
        @endif
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="site-wrap footer-inner">
            <a class="brand" href="{{ route('home') }}"><img src="{{ asset('assets/brand.webp') }}" alt="" width="30" height="30"><span>Uni<span class="gold">Share</span></span></a>
            <span>Kết nối sinh viên, chia sẻ giá trị.</span>
        </div>
    </footer>
</body>
</html>
