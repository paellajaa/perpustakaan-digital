<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
public function store(Request $request)
{
    // 1. Validasi input umum
    $request->validate([
        'login_identitas' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    // 2. Tentukan apakah inputnya Email atau NISN
    // filter_var akan mengecek apakah formatnya email atau bukan
    $fieldType = filter_var($request->login_identitas, FILTER_VALIDATE_EMAIL) ? 'e-mail' : 'nisn';

    // 3. Proses Login sesuai kolom yang dideteksi (e-mail atau nisn)
    if (! Auth::attempt([$fieldType => $request->login_identitas, 'password' => $request->password], $request->remember)) {
        return back()->withErrors([
            'login_identitas' => 'Identitas atau Kata Sandi salah.',
        ]);
    }

    $request->session()->regenerate();

    // 4. Arahkan berdasarkan peran [cite: 106]
    if (Auth::user()->peran == 'admin') {
        return redirect()->route('admin.dashboard');
    }
    
    return redirect()->intended(route('dashboard'));
}
    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
