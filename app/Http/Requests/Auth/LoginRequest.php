<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = $this->only('email', 'password');
        $remember    = $this->boolean('remember');

        // 1) Coba login normal dulu
        try {
            if (Auth::attempt($credentials, $remember)) {
                RateLimiter::clear($this->throttleKey());
                return;
            }
        } catch (\RuntimeException $e) {
            // Mis. "This password does not use the Bcrypt algorithm."
            // Kita teruskan ke fallback di bawah.
        }

        // 2) Fallback: tangani password lama (plaintext/MD5/argon2) dan rehash ke bcrypt
        $user = \App\Models\User::where('email', $this->input('email'))->first();

        if ($user) {
            $stored = (string) $user->password;               // password di DB
            $plain  = (string) $this->input('password');      // password dari form

            // Apakah 'stored' hasil password_hash() ? (bcrypt/argon2/…)
            $algoInfo = password_get_info($stored);
            $isPasswordHash = ($algoInfo['algo'] ?? 0) !== 0;

            // a) BUKAN hasil password_hash (kemungkinan plaintext/MD5)
            if (! $isPasswordHash) {
                // plaintext
                if (hash_equals($stored, $plain)) {
                    $user->password = \Illuminate\Support\Facades\Hash::make($plain);
                    $user->save();
                    Auth::login($user, $remember);
                    RateLimiter::clear($this->throttleKey());
                    return;
                }

                // MD5 legacy (32 hex)
                if (strlen($stored) === 32 && ctype_xdigit($stored) && hash_equals($stored, md5($plain))) {
                    $user->password = \Illuminate\Support\Facades\Hash::make($plain);
                    $user->save();
                    Auth::login($user, $remember);
                    RateLimiter::clear($this->throttleKey());
                    return;
                }
            }
            // b) Sudah hasil password_hash (mis. argon2) → verifikasi manual lalu rehash default (bcrypt)
            else {
                if (password_verify($plain, $stored)) {
                    // Rehash ke driver default (bcrypt) agar konsisten
                    $user->password = \Illuminate\Support\Facades\Hash::make($plain);
                    $user->save();
                    Auth::login($user, $remember);
                    RateLimiter::clear($this->throttleKey());
                    return;
                }
            }
        }

        // 3) Gagal autentikasi
        RateLimiter::hit($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
