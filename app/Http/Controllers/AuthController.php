<?php

namespace App\Http\Controllers;

use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function form()
    {
        return view('auth.login');
    }

    public function proses(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required'], Pesan::semua(), Pesan::atribut());

        $key = Str::lower($data['email']).'|'.$r->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $s = RateLimiter::availableIn($key);
            return back()->withErrors(['email' => "Terlalu banyak percobaan login. Coba lagi dalam $s detik."])->onlyInput('email');
        }

        if (! Auth::attempt($data)) {
            RateLimiter::hit($key, 60);
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }

        RateLimiter::clear($key);
        $r->session()->regenerate();
        return redirect()->intended(route('admin.home'));
    }

    public function keluar(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('scan');
    }
}
