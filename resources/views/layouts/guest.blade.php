<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Vocab For Us') }}</title>

        <!-- Prevent FOUC for Dark Mode -->
        <script>
            (function () {
                const stored = localStorage.getItem('vocab_theme');
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (stored === 'dark' || (!stored && prefersDark)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            })();
        </script>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
            <script>tailwind.config = { darkMode: 'class' };</script>
            <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
            <style>[x-cloak] { display: none !important; }</style>
        @endif
    </head>
    <body class="font-sans text-slate-900 dark:text-slate-100 antialiased bg-slate-50 dark:bg-slate-950 transition-colors">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8">
            <div class="mb-6 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white font-bold text-lg shadow-sm group-hover:bg-indigo-500 transition">
                        V
                    </span>
                    <span class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                        Vocab For Us
                    </span>
                </a>
                <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400">
                    Luyện từ vựng Tiếng Anh &amp; Tiếng Trung nhanh chóng, hiệu quả
                </p>
            </div>

            <div class="w-full sm:max-w-md px-6 py-7 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-sm rounded-2xl">
                {{ $slot }}
            </div>

            <p class="mt-6 text-sm text-slate-500 dark:text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                    &larr; Quay lại trang chủ làm thử không cần đăng nhập
                </a>
            </p>
        </div>
    </body>
</html>
