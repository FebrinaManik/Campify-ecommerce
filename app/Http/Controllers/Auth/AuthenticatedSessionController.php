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
     * Tampilkan halaman login.
     * Kalau user sudah login, langsung lempar ke dashboard (yang sudah conditional).
     */
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            // SUDAH login, jangan lihat form login lagi
            // Lempar ke route 'dashboard' biar logic punya-toko/jumlah-toko tetap dipakai
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses login.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Habis login, arahkan ke route 'dashboard'
        // redirect()->intended() akan pakai URL yang tadinya dia mau akses (kalau ada),
        // atau fallback ke route('dashboard')
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Logout.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // SELALU balik ke halaman "Tentang Kami" (guest)
        return redirect()->route('company');
    }
}
