<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    // Arahkan ke Google consent
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
        // Jika sering error state di localhost, pakai:
        // return Socialite::driver('google')->stateless()->redirect();
    }

    // Terima callback dari Google
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            // Jika pakai stateless() di redirect(), pakai juga di sini:
            // $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Throwable $e) {
            return redirect('/login')->with('status', 'Login Google dibatalkan.');
        }

        // Cari user berdasarkan email
        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            $user = User::create([
                'name'              => $googleUser->getName() ?: $googleUser->getNickname() ?: 'Google User',
                'email'             => $googleUser->getEmail(),
                'google_id'         => $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar(),
                'email_verified_at' => now(),
                'password'          => Hash::make(Str::random(32)),
            ]);
        } else {
            // Lengkapi google_id / avatar bila belum ada
            $user->forceFill([
                'google_id' => $user->google_id ?: $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar() ?: $user->avatar,
            ])->save();
        }

        Auth::login($user, remember: true);

        // Arahkan ke halaman yang diinginkan (aman tanpa nama route)
        return redirect()->intended('/');
    }
}
