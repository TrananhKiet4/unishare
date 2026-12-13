@extends('layout')
@section('title', 'Tin đã lưu')
@section('content')
<div class="site-wrap page-content">
    <div class="page-heading"><a class="back-link" href="{{ route('account') }}" aria-label="Về tài khoản"><x-icon name="back" /></a><h1>Tin đã lưu</h1></div>
    @if ($listings->isEmpty())
        <div class="empty-state"><x-icon name="heart" /><h2>Bạn chưa lưu tin nào</h2><a class="btn btn-gold" href="{{ route('listings.index') }}">Khám phá sản phẩm</a></div>
    @else
        <div class="product-grid">@foreach ($listings as $listing) @include('market.card') @endforeach</div>
        {{ $listings->links() }}
    @endif
</div>
@endsection
