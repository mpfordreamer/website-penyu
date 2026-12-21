<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function create()
    {
        return view('admin.login');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['username' => 'required|string|max:64', 'password' => 'required|string|max:1024']);
        $data['username'] = strtolower(trim($data['username']));
        $account = hash_hmac('sha256', $data['username'], (string) config('app.key'));
        $network = hash_hmac('sha256', (string) $request->ip(), (string) config('app.key'));
        $keys = ['admin-account:'.$account, 'admin-network:'.$network];
        if (RateLimiter::tooManyAttempts($keys[0], 5) || RateLimiter::tooManyAttempts($keys[1], 20)) {
            throw ValidationException::withMessages(['username' => 'Terlalu banyak percobaan. Tunggu satu menit sebelum mencoba kembali.']);
        }
        if (! Auth::guard('admin')->attempt($data)) {
            foreach ($keys as $key) {
                RateLimiter::hit($key, 60);
            }
            throw ValidationException::withMessages(['username' => 'Username atau password tidak sesuai.']);
        }
        foreach ($keys as $key) {
            RateLimiter::clear($key);
        }
        $request->session()->regenerate();

        return redirect()->intended(route('admin.articles.index'));
    }

    public function destroy(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
