<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        // load relasi store supaya di view bisa cek: user punya toko atau tidak
        $user = $request->user()->load('store');

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Halaman "Keamanan & Login".
     * Route: GET /keamanan-login  (security.index)
     */
    public function security(Request $request): View
    {
        $user = $request->user()->load('store');

        return view('profile.security', [
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        // VALIDASI SEMUA FIELD PROFIL
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'phone'     => ['nullable', 'string', 'max:30'],
            'birthdate' => ['nullable', 'date'],

            // avatar opsional (max ±2MB)
            'avatar' => ['nullable', 'image', 'max:2048'],

            // privacy & notif (checkbox)
            'email_public'          => ['nullable', 'boolean'],
            'birthdate_public'      => ['nullable', 'boolean'],
            'notif_order_email'     => ['nullable', 'boolean'],
            'notif_marketing_email' => ['nullable', 'boolean'],
        ]);

        // HANDLE AVATAR (upload baru + hapus lama)
        if ($request->hasFile('avatar')) {
            if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
                Storage::disk('public')->delete($user->avatar_path);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar_path'] = $path;
        }

        // CHECKBOX → BOOLEAN (kalau nggak dicentang, default false)
        $validated['email_public']          = $request->boolean('email_public');
        $validated['birthdate_public']      = $request->boolean('birthdate_public');
        $validated['notif_order_email']     = $request->boolean('notif_order_email');
        $validated['notif_marketing_email'] = $request->boolean('notif_marketing_email');

        // RESET VERIFIKASI EMAIL KALAU EMAIL BERUBAH
        if (array_key_exists('email', $validated) && $validated['email'] !== $user->email) {
            $user->email_verified_at = null;
        }

        // SIMPAN PERUBAHAN
        $user->fill($validated);
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account (tanpa konfirmasi password, sesuai UI sekarang).
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        // optional: hapus avatar dari storage biar nggak nyampah
        if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        // logout dulu
        Auth::logout();

        // hapus akun
        $user->delete();

        // reset sesi
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // balik ke landing (route 'company' = '/')
        return Redirect::route('company');
    }
}
