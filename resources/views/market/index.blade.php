@extends('layout')
@section('title', 'Khám phá')
@section('content')
<div class="search-band">
    <form class="site-wrap search-form" action="{{ route('listings.index') }}" method="get">
        <label class="search-input"><x-icon name="search" /><input class="form-control" name="q" value="{{ $filters['q'] }}" maxlength="100" placeholder="Tìm kiếm sản phẩm..." aria-label="Tìm kiếm sản phẩm"></label>
        @foreach (['category', 'region', 'type', 'sort', 'price'] as $key)
            @if ($filters[$key] !== '') <input type="hidden" name="{{ $key }}" value="{{ $filters[$key] }}"> @endif
        @endforeach
        <button class="btn btn-gold" type="submit">Tìm kiếm</button>
    </form>
</div>
<div class="site-wrap market-shell">
    <aside class="market-sidebar" aria-label="Bộ lọc sản phẩm">
        <details class="filter-panel" open>
            <summary>Bộ lọc</summary>
            <nav class="category-list" aria-label="Danh mục">
                <h2>Danh mục</h2>
                @foreach (['' => ['Tất cả', 'grid'], ...$categories] as $key => [$label, $icon])
                    <a @class(['selected' => $filters['category'] === $key]) href="{{ route('listings.index', array_filter([...$filters, 'category' => $key], fn ($value) => $value !== '')) }}">
                        <x-icon :name="$icon" /> {{ $label }}
                    </a>
                @endforeach
            </nav>
            <form class="filter-form" method="get" action="{{ route('listings.index') }}">
                @foreach (['q', 'category', 'sort'] as $key)
                    @if ($filters[$key] !== '') <input type="hidden" name="{{ $key }}" value="{{ $filters[$key] }}"> @endif
                @endforeach
                <label for="filter-region" class="form-label">Khu vực</label>
                <input class="form-control" id="filter-region" name="region" list="market-regions" maxlength="100" value="{{ $filters['region'] }}" placeholder="Nhập tỉnh hoặc quận">
                <datalist id="market-regions">@foreach ($regions as $region)<option value="{{ $region }}">@endforeach</datalist>
                <label for="filter-type" class="form-label">Hình thức</label>
                <select class="form-select" id="filter-type" name="type"><option value="">Tất cả</option>
                    @foreach ($types as $key => [$label])<option value="{{ $key }}" @selected($filters['type'] === $key)>{{ $label }}</option>@endforeach
                </select>
                <label for="filter-price" class="form-label">Khoảng giá</label>
                <select class="form-select" id="filter-price" name="price">
                    <option value="">Tất cả</option>
                    <option value="under-100" @selected($filters['price'] === 'under-100')>Dưới 100.000 ₫</option>
                    <option value="100-500" @selected($filters['price'] === '100-500')>100.000–500.000 ₫</option>
                    <option value="over-500" @selected($filters['price'] === 'over-500')>Trên 500.000 ₫</option>
                </select>
                <button class="btn btn-gold" type="submit">Áp dụng</button>
                @if (array_filter($filters)) <a class="text-link" href="{{ route('listings.index') }}">Xóa bộ lọc</a> @endif
            </form>
        </details>
    </aside>
    <section aria-labelledby="explore-title" class="market-results">
        <div class="section-heading">
            <h1 id="explore-title">Khám phá sản phẩm</h1>
            <form method="get" action="{{ route('listings.index') }}" class="sort-form">
                @foreach (['q', 'category', 'region', 'type', 'price'] as $key)
                    @if ($filters[$key] !== '') <input type="hidden" name="{{ $key }}" value="{{ $filters[$key] }}"> @endif
                @endforeach
                <select class="form-select" aria-label="Sắp xếp sản phẩm" name="sort" data-submit>
                    <option value="">Mới nhất</option>
                    <option value="price-asc" @selected($filters['sort'] === 'price-asc')>Giá tăng dần</option>
                    <option value="price-desc" @selected($filters['sort'] === 'price-desc')>Giá giảm dần</option>
                </select>
                <noscript><button class="btn btn-outline-gold" type="submit">Sắp xếp</button></noscript>
            </form>
        </div>
        @if ($filters['q'] !== '')<p class="muted">{{ $listings->total() }} kết quả cho “{{ $filters['q'] }}”</p>@endif
        @if ($listings->isEmpty())
            <div class="empty-state">
                <x-icon name="search" />
                @if (array_filter(\Illuminate\Support\Arr::except($filters, ['sort']), fn ($value) => $value !== ''))
                    <h2>Chưa tìm thấy sản phẩm</h2>
                    <p>Thử đổi từ khóa hoặc bộ lọc.</p>
                    <a class="btn btn-outline-gold" href="{{ route('listings.index') }}">Xem tất cả sản phẩm</a>
                @else
                    <h2>Chưa có tin đăng</h2>
                    <a class="btn btn-gold" href="{{ route('listings.create') }}">Đăng tin</a>
                @endif
            </div>
        @else
            <div class="product-grid">@foreach ($listings as $listing) @include('market.card') @endforeach</div>
            {{ $listings->links() }}
        @endif
    </section>
</div>
@endsection
