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
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $login = $this->input('login');
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // "Ingat saya": cookie remember berlaku 30 hari (menit). Tanpa centang, login hanya untuk sesi browser.
        Auth::guard('web')->setRememberDuration(60 * 24 * 30);

        if (!Auth::attempt([$field => $login, 'password' => $this->input('password')], $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());
            RateLimiter::hit($this->accountKey(), 900);

            throw ValidationException::withMessages([
                'login' => __('flash.login_failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        RateLimiter::clear($this->accountKey());
    }

    public function ensureIsNotRateLimited(): void
    {
        // 5 kali per akun dan IP; 20 kali per akun dalam 15 menit dari IP mana pun.
        $key = RateLimiter::tooManyAttempts($this->accountKey(), 20) ? $this->accountKey() : $this->throttleKey();

        if ($key === $this->throttleKey() && !RateLimiter::tooManyAttempts($key, 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'login' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    private function accountKey(): string
    {
        return 'login-akun|'.Str::transliterate(Str::lower($this->input('login')));
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->input('login')) . '|' . $this->ip());
    }
}
