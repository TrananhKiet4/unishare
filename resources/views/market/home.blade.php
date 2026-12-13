@extends('layout')
@section('content')
<section class="hero">
    <div class="site-wrap hero-inner">
        <div class="hero-copy">
            <h1>Uni<span class="gold">Share</span></h1>
            <p>Kết nối sinh viên - Chia sẻ giá trị<br>Tiết kiệm hôm nay, bền vững ngày mai!</p>
            <a class="btn btn-gold hero-cta" href="{{ route('listings.index') }}">Khám phá ngay <x-icon name="arrow" /></a>
        </div>
        <img class="hero-art" src="{{ asset('assets/hero.webp') }}" alt="Hai sinh viên với sách, ba lô và biểu tượng tái sử dụng" width="768" height="470" fetchpriority="high">
    </div>
</section>
<section class="site-wrap benefits" aria-label="Các hình thức giao dịch">
    <a class="benefit" href="{{ route('listings.index', ['type' => 'sale']) }}"><x-icon name="tag" /><span>Mua bán<br>đa dạng sản phẩm</span></a>
    <a class="benefit" href="{{ route('listings.index', ['type' => 'swap']) }}"><x-icon name="repeat" /><span>Trao đổi dễ dàng</span></a>
    <a class="benefit" href="{{ route('listings.index', ['type' => 'rent']) }}"><x-icon name="clock" /><span>Cho thuê linh hoạt</span></a>
    <div class="benefit"><x-icon name="leaf" /><span>Cùng chung tay<br>vì môi trường</span></div>
</section>
@endsection
