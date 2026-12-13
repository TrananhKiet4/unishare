@extends('layout')
@section('title', 'Đăng nhập')
@section('content')
<div class="auth-panel">
    <h1>Đăng nhập</h1>
    <x-errors />
    <form class="post-fields" method="post" action="{{ route('login') }}">
        @csrf
        <div><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required></div>
        <x-password-field id="password" label="Mật khẩu" name="password" autocomplete="current-password" required />
        <label class="check-label"><input class="form-check-input" type="checkbox" name="remember" value="1" @checked(old('remember'))> Ghi nhớ đăng nhập</label>
        <button class="btn btn-gold" type="submit">Đăng nhập</button>
    </form>
    <p class="auth-switch">Bạn chưa có tài khoản? <a class="text-link" href="{{ route('register') }}">Đăng ký</a></p>
</div>
@endsection
