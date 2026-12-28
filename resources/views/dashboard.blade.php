@extends('layouts.app')

@section('title', 'Bảng điều khiển — Vocab For Us')

@section('content')
<div class="space-y-6">
    <!-- Greeting & Quick CTA -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">
                Xin chào, {{ $user->name }} 👋
            </h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                Theo dõi chuỗi học tập, nhiệm vụ ngày, huy hiệu và lịch sử luyện tập của bạn.
            </p>
        </div>
        <a href="{{ route('home') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
            <span>Luyện bài mới</span>
            <span aria-hidden="true">&rarr;</span>
        </a>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Streak hiện tại</div>
            <div class="mt-2 text-3xl font-bold text-orange-600 dark:text-orange-400">🔥 {{ $user->current_streak }}</div>
            <div class="mt-1 text-xs text-slate-400">ngày liên tiếp</div>
        </div>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Streak dài nhất</div>
            <div class="mt-2 text-3xl font-bold text-indigo-600 dark:text-indigo-400">🏆 {{ $user->longest_streak }}</div>
            <div class="mt-1 text-xs text-slate-400">kỷ lục cá nhân</div>
        </div>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Tổng từ trả lời đúng</div>
            <div class="mt-2 text-3xl font-bold text-emerald-600 dark:text-emerald-400">{{ number_format($stats['total_correct']) }}</div>
            <div class="mt-1 text-xs text-slate-400">qua {{ $stats['total_attempts'] }} bài quiz</div>
        </div>
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 shadow-sm">
            <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Độ chính xác trung bình</div>
            <div class="mt-2 text-3xl font-bold text-slate-900 dark:text-white">{{ $stats['average_accuracy'] }}%</div>
            <div class="mt-1 text-xs text-slate-400">trên tất cả bài đã làm</div>
        </div>
    </div>

    <!-- Daily Quests & Achievements -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Daily Quests -->
        <section class="lg:col-span-5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Nhiệm vụ ngày hôm nay</h2>
                <span class="text-xs text-slate-400">{{ now()->format('d/m/Y') }}</span>
            </div>

            <div class="space-y-3.5">
                @foreach ($dailyQuests as $quest)
                    @php
                        $pct = $quest->target_value > 0 ? min(100, (int) round(($quest->current_value / $quest->target_value) * 100)) : 0;
                    @endphp
                    <div class="p-4 rounded-xl border {{ $quest->is_completed ? 'border-emerald-200 dark:border-emerald-500/30 bg-emerald-50/50 dark:bg-emerald-500/10' : 'border-slate-200 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-800/40' }}">
                        <div class="flex items-start justify-between gap-2 text-sm">
                            <span class="font-medium {{ $quest->is_completed ? 'text-emerald-800 dark:text-emerald-300' : 'text-slate-800 dark:text-slate-100' }}">
                                {{ $quest->title }}
                            </span>
                            <span class="text-xs font-bold shrink-0 {{ $quest->is_completed ? 'text-emerald-600 dark:text-emerald-400' : 'text-indigo-600 dark:text-indigo-400' }}">
                                {{ $quest->is_completed ? 'Hoàn thành ✓' : "{$quest->current_value}/{$quest->target_value}" }}
                            </span>
                        </div>
                        <div class="mt-2.5 h-2 w-full rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
                            <div class="h-full rounded-full transition-all {{ $quest->is_completed ? 'bg-emerald-500' : 'bg-indigo-600' }}" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Achievements -->
        <section class="lg:col-span-7 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">Huy hiệu thành tích</h2>
                <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400">
                    {{ $achievements->where('unlocked', true)->count() }}/{{ $achievements->count() }} đã mở khóa
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @foreach ($achievements as $ach)
                    <div class="p-3.5 rounded-xl border flex items-start gap-3 transition {{ $ach['unlocked'] ? 'border-amber-200 dark:border-amber-500/30 bg-amber-50/60 dark:bg-amber-500/10' : 'border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30 opacity-60' }}">
                        <div class="text-2xl shrink-0 {{ $ach['unlocked'] ? '' : 'grayscale' }}">
                            {{ $ach['icon'] }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-1.5">
                                <span>{{ $ach['name'] }}</span>
                                @if ($ach['unlocked'])
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-200/80 dark:bg-amber-500/30 text-amber-800 dark:text-amber-200">Đã mở</span>
                                @endif
                            </div>
                            <p class="mt-0.5 text-xs text-slate-600 dark:text-slate-400">{{ $ach['description'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <!-- Recent Quiz History -->
    <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-5 sm:p-6">
        <h2 class="text-base font-bold text-slate-900 dark:text-white mb-4">Lịch sử làm bài gần đây</h2>

        @if ($recentAttempts->isEmpty())
            <div class="text-center py-8 text-sm text-slate-500 dark:text-slate-400">
                Bạn chưa hoàn thành bài quiz nào. <a href="{{ route('home') }}" class="text-indigo-600 dark:text-indigo-400 font-semibold hover:underline">Bắt đầu ngay!</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase text-slate-400 border-b border-slate-200 dark:border-slate-800">
                        <tr>
                            <th class="py-2.5 pr-4">Ngôn ngữ / Cấp độ</th>
                            <th class="py-2.5 px-4">Chủ đề</th>
                            <th class="py-2.5 px-4">Kết quả</th>
                            <th class="py-2.5 px-4">Chính xác</th>
                            <th class="py-2.5 px-4">Thời gian</th>
                            <th class="py-2.5 pl-4 text-right">Hoàn thành</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                        @foreach ($recentAttempts as $attempt)
                            @php
                                $m = floor($attempt->duration_seconds / 60);
                                $s = $attempt->duration_seconds % 60;
                            @endphp
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                <td class="py-3 pr-4 font-medium text-slate-900 dark:text-white">
                                    {{ $attempt->language?->name }} · <span class="text-indigo-600 dark:text-indigo-400">{{ $attempt->level?->code }}</span>
                                </td>
                                <td class="py-3 px-4 text-slate-600 dark:text-slate-300">
                                    {{ $attempt->topic?->name ?? 'Tất cả chủ đề' }}
                                </td>
                                <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">
                                    {{ $attempt->correct_answers }}/{{ $attempt->total_questions }}
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $attempt->accuracy >= 80 ? 'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300' : 'bg-amber-100 dark:bg-amber-500/20 text-amber-700 dark:text-amber-300' }}">
                                        {{ $attempt->accuracy }}%
                                    </span>
                                </td>
                                <td class="py-3 px-4 font-mono text-xs text-slate-600 dark:text-slate-300">
                                    {{ sprintf('%02d:%02d', $m, $s) }}
                                </td>
                                <td class="py-3 pl-4 text-right text-xs text-slate-500 dark:text-slate-400">
                                    {{ $attempt->completed_at->format('d/m/Y H:i') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
