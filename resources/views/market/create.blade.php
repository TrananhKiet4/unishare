@extends('layout')
@section('title', 'Đăng tin mới')
@section('content')
<div class="site-wrap page-content">
    <div class="page-heading"><a class="back-link" href="{{ route('listings.index') }}" aria-label="Quay lại"><x-icon name="back" /></a><h1>Đăng tin mới</h1></div>
    <x-errors />
    <form class="post-grid" action="{{ route('listings.store') }}" method="post" enctype="multipart/form-data" data-post>
        @csrf
        <div>
            <label class="upload-zone" for="images">
                <x-icon name="camera" />
                <strong>Tải ảnh lên</strong>
                <span>JPG, PNG hoặc WebP<br>Tối đa 5 ảnh, 4 MB mỗi ảnh</span>
            </label>
            <input class="upload-input" type="file" id="images" name="images[]" accept="image/jpeg,image/png,image/webp" aria-describedby="upload-state" required multiple data-images>
            <p id="upload-state" class="muted" aria-live="polite"></p>
            <div class="upload-previews" data-previews></div>
        </div>
        <div class="post-fields">
            <div><label class="form-label" for="title">Tiêu đề sản phẩm <span>*</span></label><input class="form-control" id="title" name="title" value="{{ old('title') }}" maxlength="120" placeholder="Nhập tiêu đề..." required></div>
            <div><label class="form-label" for="category">Danh mục <span>*</span></label>
                <select class="form-select" id="category" name="category" required><option value="">Chọn danh mục</option>
                @foreach (config('marketplace.categories') as $key => [$label])<option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>@endforeach
                </select>
            </div>
            <div><label class="form-label" for="description">Mô tả sản phẩm <span>*</span></label><textarea class="form-control" id="description" name="description" rows="3" maxlength="4000" placeholder="Mô tả chi tiết về sản phẩm..." required>{{ old('description') }}</textarea></div>
            <div class="field-pair">
                <div><label class="form-label" for="region">Khu vực <span>*</span></label><input class="form-control" id="region" name="region" value="{{ old('region') }}" maxlength="100" placeholder="Ví dụ Thủ Đức, TP. Hồ Chí Minh" list="region-hints" required>
                    <datalist id="region-hints">@foreach (config('marketplace.regions') as $region)<option value="{{ $region }}">@endforeach</datalist>
                </div>
                <div><label class="form-label" for="condition">Tình trạng <span>*</span></label>
                    <select class="form-select" id="condition" name="condition" required><option value="">Chọn tình trạng</option>
                    @foreach (config('marketplace.conditions') as $key => $label)<option value="{{ $key }}" @selected(old('condition') === $key)>{{ $label }}</option>@endforeach
                    </select>
                </div>
            </div>
            <div class="field-pair">
                <div><label class="form-label" for="type">Hình thức giao dịch <span>*</span></label>
                    <select class="form-select" id="type" name="type" required data-type>
                    @foreach (config('marketplace.types') as $key => [$label])<option value="{{ $key }}" @selected(old('type', 'sale') === $key)>{{ $label }}</option>@endforeach
                    </select>
                </div>
                <div data-for="sale rent"><label class="form-label" for="price"><span data-price-label>Giá bán</span> <span>*</span></label><input class="form-control" type="number" id="price" name="price" value="{{ old('price') }}" min="0" max="2000000000" step="1" placeholder="Nhập giá (VNĐ)"></div>
                <div data-for="rent"><label class="form-label" for="rental_unit">Đơn vị thuê <span>*</span></label>
                    <select class="form-select" id="rental_unit" name="rental_unit"><option value="">Chọn đơn vị</option>
                    @foreach (config('marketplace.rental_units') as $key => $label)<option value="{{ $key }}" @selected(old('rental_unit') === $key)>Theo {{ $label }}</option>@endforeach
                    </select>
                </div>
                <div data-for="swap"><label class="form-label" for="swap_for">Món đồ muốn đổi <span>*</span></label><input class="form-control" id="swap_for" name="swap_for" value="{{ old('swap_for') }}" maxlength="200" placeholder="Ví dụ Giáo trình Marketing"></div>
            </div>
            <button class="btn btn-gold post-submit" type="submit">Đăng tin</button>
        </div>
    </form>
</div>
@endsection
