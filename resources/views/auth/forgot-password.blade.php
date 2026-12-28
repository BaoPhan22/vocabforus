<x-guest-layout>
    <h1 class="text-xl font-bold text-slate-900 dark:text-white mb-2 text-center">
        Quên mật khẩu
    </h1>
    <p class="mb-5 text-sm text-slate-600 dark:text-slate-400 text-center">
        Nhập địa chỉ email của bạn, chúng tôi sẽ gửi liên kết đặt lại mật khẩu.
    </p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full rounded-xl" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <button type="submit"
                class="w-full py-2.5 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm transition shadow-sm">
            Gửi liên kết đặt lại mật khẩu
        </button>

        <p class="text-center text-sm text-slate-600 dark:text-slate-400 pt-2">
            <a href="{{ route('login') }}" class="font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                Quay lại đăng nhập
            </a>
        </p>
    </form>
</x-guest-layout>
