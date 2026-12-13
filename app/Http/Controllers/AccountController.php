<?php

namespace App\Http\Controllers;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{
    public function register(Request $request)
    {
        $this->normalizeEmail($request);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['bail', 'required', 'email', 'max:254', 'ends_with:.edu.vn', 'unique:users,email'],
            'password' => ['bail', 'required', 'string', 'confirmed', Password::min(8), $this->passwordBytes(...)],
        ]);

        Auth::login(User::create($data));
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function login(Request $request)
    {
        $this->normalizeEmail($request);
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:254'],
            'password' => ['bail', 'required', 'string', $this->passwordBytes(...)],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Email hoặc mật khẩu không chính xác.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function profile(Request $request)
    {
        $user = $request->user()->loadCount(['listings', 'savedListings']);

        return view('auth.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'school' => ['nullable', 'string', 'max:150'],
        ]);
        $request->user()->forceFill($data)->save();

        return back()->with('status', 'Đã cập nhật thông tin cá nhân.');
    }

    private function normalizeEmail(Request $request): void
    {
        $email = $request->input('email');

        if (is_string($email)) {
            $request->merge(['email' => Str::lower($email)]);
        }
    }

    private function passwordBytes(string $attribute, string $value, Closure $fail): void
    {
        if (strlen($value) > 72 || str_contains($value, "\0")) {
            $fail('Mật khẩu phải có dung lượng tối đa 72 byte và chỉ chứa các ký tự hợp lệ.');
        }
    }
}
