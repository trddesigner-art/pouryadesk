<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // فرم لاگین (اختیاری)
    public function showLoginForm()
    {
        return view('auth.login'); // یک ویو ساده برای لاگین
    }

    // ورود کاربر
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard')->with('success', 'ورود موفقیت‌آمیز بود.');
        }

        return back()->withErrors([
            'email' => 'نام کاربری یا رمز عبور اشتباه است.',
        ]);
    }

    // خروج کاربر
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'خروج با موفقیت انجام شد.');
    }
}
