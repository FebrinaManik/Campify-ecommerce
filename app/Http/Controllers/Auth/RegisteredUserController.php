<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan form register.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Proses register user baru.
     */
    public function store(Request $request)
    {
        // --- Normalisasi birthdate dulu (kalau user isi DD-MM-YYYY) ---
        $rawBirthdate = $request->input('birthdate');

        if ($rawBirthdate && preg_match('/^\d{2}-\d{2}-\d{4}$/', $rawBirthdate)) {
            [$d, $m, $y] = explode('-', $rawBirthdate);

            // jadikan Y-m-d supaya lolos rule "date" dan mudah disimpan ke DB
            $request->merge([
                'birthdate' => "{$y}-{$m}-{$d}",
            ]);
        }

        // --- Validasi input ---
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password'  => ['required', 'confirmed', Rules\Password::defaults()],
            'birthdate' => ['required', 'date', 'before_or_equal:today'],
            'phone'     => ['nullable', 'string', 'max:30'],
        ]);

        // --- Buat user baru ---
        $user = User::create([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'phone'     => $validated['phone'] ?? null,
            'birthdate' => $validated['birthdate'],
            'password'  => Hash::make($validated['password']),
            'role'      => 'buyer', // default: semua yang register jadi buyer dulu
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Lewat route dashboard (yang sudah punya logic: punya toko / belum)
        return redirect()->route('dashboard');
    }
}
