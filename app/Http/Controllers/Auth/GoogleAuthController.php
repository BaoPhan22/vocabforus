<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (blank(config('services.google.client_id')) || blank(config('services.google.client_secret'))) {
            return redirect()->route('login')->withErrors([
                'email' => 'Đăng nhập bằng Google chưa được cấu hình (GOOGLE_CLIENT_ID / GOOGLE_CLIENT_SECRET).',
            ]);
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            Log::warning('Google OAuth callback failed', ['error' => $e->getMessage()]);

            return redirect()->route('login')->withErrors([
                'email' => 'Không thể đăng nhập bằng Google. Vui lòng thử lại.',
            ]);
        }

        $email = $googleUser->getEmail();
        if (blank($email)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Tài khoản Google không cung cấp địa chỉ email.',
            ]);
        }

        $user = User::query()
            ->where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            $updates = [];
            if ($user->google_id !== $googleUser->getId()) {
                $updates['google_id'] = $googleUser->getId();
            }
            if (filled($googleUser->getAvatar())) {
                $updates['avatar'] = $googleUser->getAvatar();
            }
            if ($user->email_verified_at === null) {
                $updates['email_verified_at'] = now();
            }
            if (count($updates) > 0) {
                $user->update($updates);
            }
        } else {
            $user = User::create([
                'name' => $googleUser->getName() ?: strstr($email, '@', true),
                'email' => $email,
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
                'password' => null,
            ]);
        }

        Auth::login($user, remember: true);
        request()->session()->regenerate();

        return redirect()->intended(route('home'));
    }
}
