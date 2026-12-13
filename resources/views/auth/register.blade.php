@extends('layout')
@section('title', 'Đăng ký')
@section('content')
<div class="auth-panel">
    <h1>Đăng ký tài khoản</h1>
    <x-errors />
    <form class="post-fields" method="post" action="{{ route('register') }}">
        @csrf
        <div><label class="form-label" for="name">Họ và tên</label><input class="form-control" id="name" name="name" value="{{ old('name') }}" maxlength="80" autocomplete="name" required></div>
        <div>
            <label class="form-label" for="email">Email sinh viên</label>
            <input class="form-control" id="email" name="email" type="email" maxlength="254" value="{{ old('email') }}" autocomplete="email" aria-describedby="student-email-hint" required>
            <div class="form-text muted" id="student-email-hint">Dùng địa chỉ do trường cấp có đuôi .edu.vn.</div>
        </div>
        <x-password-field id="password" label="Mật khẩu" name="password" minlength="8" maxlength="72" placeholder="Ít nhất 8 ký tự" autocomplete="new-password" required />
        <x-password-field id="confirmation" label="Nhập lại mật khẩu" toggle-label="mật khẩu xác nhận" name="password_confirmation" maxlength="72" autocomplete="new-password" required />
        <button class="btn btn-gold" type="submit">Đăng ký</button>
    </form>
    <p class="auth-switch">Đã có tài khoản? <a class="text-link" href="{{ route('login') }}">Đăng nhập</a></p>
</div>
@endsection
