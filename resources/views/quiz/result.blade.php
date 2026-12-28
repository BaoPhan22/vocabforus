@extends('layouts.app')

@section('title', 'Kết quả Quiz — Vocab For Us')

@section('content')
@php
    $meta = $result['meta'];
    $summary = $result['summary'];
    $gamification = $result['gamification'];
    $wrongIds = $result['wrong_vocabulary_ids'];
    $mins = floor($summary['duration_seconds'] / 60);
    $secs = $summary['duration_seconds'] % 60;
    $formattedTime = sprintf('%02d:%02d', $mins, $secs);
@endphp

<div class="max-w-4xl mx-auto space-y-6" x-data="{ filter: 'all' }">
    <!-- Summary Header Card -->
    <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200 dark:border-slate-800">
            <div>
                <div class="flex flex-wrap items-center gap-2 text-xs font-semibold mb-2">
                    <span class="px-2.5 py-1 rounded-full bg-indigo-50 dark:bg-indigo-500/15 text-indigo-700 dark:text-indigo-300">{{ $meta['language_name'] }}</span>
                    <span class="px-2.5 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">{{ $meta['level_name'] }}</span>
                    <span class="px-2.5 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400">{{ $meta['topic_name'] }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">
                    @if ($summary['accuracy'] >= 90)
                        Xuất sắc! 🎉
                    @elseif ($summary['accuracy'] >= 70)
                        Làm tốt lắm! 👏
                    @else
                        Cố gắng lên nhé! 💪
                    @endif
                </h1>
            </div>

            <div class="grid grid-cols-3 gap-3 text-center">
                <div class="px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200/70 dark:border-slate-700">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Số câu đúng</div>
                    <div class="mt-0.5 text-xl font-bold text-slate-900 dark:text-white">
                        {{ $summary['correct_answers'] }}/{{ $summary['total_questions'] }}
                    </div>
                </div>
                <div class="px-4 py-3 rounded-xl bg-indigo-50 dark:bg-indigo-500/15 border border-indigo-200/70 dark:border-indigo-500/30">
                    <div class="text-xs text-indigo-700 dark:text-indigo-300">Chính xác</div>
                    <div class="mt-0.5 text-xl font-bold text-indigo-700 dark:text-indigo-300">
                        {{ $summary['accuracy'] }}%
                    </div>
                </div>
                <div class="px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200/70 dark:border-slate-700">
                    <div class="text-xs text-slate-500 dark:text-slate-400">Thời gian</div>
                    <div class="mt-0.5 text-xl font-bold font-mono text-slate-900 dark:text-white">
                        {{ $formattedTime }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Guest Prompt OR Gamification Updates -->
        @if ($result['is_guest'])
            <div class="mt-5 p-4 rounded-xl bg-indigo-50/70 dark:bg-indigo-500/10 border border-indigo-200 dark:border-indigo-500/25 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-sm text-indigo-900 dark:text-indigo-200">
                    <strong>Bạn đang ở chế độ khách.</strong> Đăng nhập để lưu lịch sử làm bài, tích lũy Streak, nhiệm vụ ngày và mở khóa huy hiệu!
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
                        Đăng nhập ngay
                    </a>
                </div>
            </div>
        @elseif (is_array($gamification))
            <div class="mt-5 space-y-3">
                <div class="flex flex-wrap items-center gap-2.5 text-sm">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-orange-50 dark:bg-orange-500/15 border border-orange-200 dark:border-orange-500/30 text-orange-700 dark:text-orange-300 font-semibold">
                        🔥 Streak hiện tại: {{ $gamification['streak']['current_streak'] }} ngày
                        @if ($gamification['streak']['increased'])
                            <span class="text-xs font-normal">(+1 hôm nay!)</span>
                        @endif
                    </span>
                </div>

                @if (! empty($gamification['completed_quests']))
                    <div class="p-3.5 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/30">
                        <div class="text-xs font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300 mb-1.5">
                            ✓ Hoàn thành nhiệm vụ ngày
                        </div>
                        <ul class="space-y-1 text-sm text-emerald-900 dark:text-emerald-200">
                            @foreach ($gamification['completed_quests'] as $quest)
                                <li>• {{ $quest['title'] }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (! empty($gamification['unlocked_achievements']))
                    <div class="p-3.5 rounded-xl bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/30">
                        <div class="text-xs font-bold uppercase tracking-wider text-amber-700 dark:text-amber-300 mb-2">
                            🏆 Mở khóa huy hiệu mới
                        </div>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach ($gamification['unlocked_achievements'] as $ach)
                                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-amber-200 dark:border-amber-500/30 text-sm">
                                    <span class="text-lg">{{ $ach['icon'] }}</span>
                                    <div>
                                        <div class="font-semibold text-slate-900 dark:text-white">{{ $ach['name'] }}</div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400">{{ $ach['description'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="mt-6 flex flex-wrap items-center gap-3">
            @if (count($wrongIds) > 0)
                <form method="POST" action="{{ route('quiz.start') }}">
                    @csrf
                    <input type="hidden" name="language_id" value="{{ $meta['language_id'] }}">
                    <input type="hidden" name="level_id" value="{{ $meta['level_id'] }}">
                    <input type="hidden" name="topic_id" value="{{ $meta['topic_id'] ?? '' }}">
                    <input type="hidden" name="show_phonetic" value="1">
                    @foreach ($wrongIds as $wid)
                        <input type="hidden" name="vocabulary_ids[]" value="{{ $wid }}">
                    @endforeach
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold shadow-sm transition">
                        Làm lại các từ sai ({{ count($wrongIds) }})
                    </button>
                </form>
            @endif

            <form method="POST" action="{{ route('quiz.start') }}">
                @csrf
                <input type="hidden" name="language_id" value="{{ $meta['language_id'] }}">
                <input type="hidden" name="level_id" value="{{ $meta['level_id'] }}">
                <input type="hidden" name="topic_id" value="{{ $meta['topic_id'] ?? '' }}">
                <input type="hidden" name="show_phonetic" value="1">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                    Làm đề mới
                </button>
            </form>

            <a href="{{ route('home') }}"
               class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                Quay về chọn chủ đề
            </a>
        </div>
    </section>

    <!-- Review List -->
    <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-5 sm:p-7">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                Xem lại chi tiết ({{ $summary['total_questions'] }} câu)
            </h2>
            <div class="inline-flex rounded-xl border border-slate-200 dark:border-slate-700 p-1 text-xs font-semibold">
                <button type="button" @click="filter = 'all'"
                        :class="filter === 'all' ? 'bg-indigo-600 text-white' : 'text-slate-600 dark:text-slate-300'"
                        class="px-3 py-1 rounded-lg transition">Tất cả</button>
                <button type="button" @click="filter = 'wrong'"
                        :class="filter === 'wrong' ? 'bg-rose-600 text-white' : 'text-slate-600 dark:text-slate-300'"
                        class="px-3 py-1 rounded-lg transition">Câu sai ({{ $summary['wrong_answers'] }})</button>
                <button type="button" @click="filter = 'correct'"
                        :class="filter === 'correct' ? 'bg-emerald-600 text-white' : 'text-slate-600 dark:text-slate-300'"
                        class="px-3 py-1 rounded-lg transition">Câu đúng ({{ $summary['correct_answers'] }})</button>
            </div>
        </div>

        <div class="space-y-3">
            @foreach ($result['review'] as $index => $item)
                <div
                    x-show="filter === 'all' || (filter === 'correct' && {{ $item['is_correct'] ? 'true' : 'false' }}) || (filter === 'wrong' && {{ $item['is_correct'] ? 'false' : 'true' }})"
                    class="p-4 rounded-xl border {{ $item['is_correct'] ? 'border-emerald-200/80 dark:border-emerald-500/25 bg-emerald-50/40 dark:bg-emerald-500/5' : 'border-rose-200/80 dark:border-rose-500/25 bg-rose-50/40 dark:bg-rose-500/5' }}"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold px-2 py-0.5 rounded-md {{ $item['is_correct'] ? 'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300' : 'bg-rose-100 dark:bg-rose-500/20 text-rose-700 dark:text-rose-300' }}">
                                    Câu {{ $index + 1 }} · {{ $item['is_correct'] ? 'Đúng' : 'Sai' }}
                                </span>
                                @if ($item['part_of_speech'])
                                    <span class="text-xs text-slate-500 dark:text-slate-400">({{ $item['part_of_speech'] }})</span>
                                @endif
                            </div>
                            <div class="font-semibold text-slate-900 dark:text-white">
                                {{ $item['meaning_vi'] }}
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-4 sm:text-right">
                            @if (! $item['is_correct'])
                                <div>
                                    <div class="text-[11px] uppercase tracking-wider text-rose-600 dark:text-rose-400 font-semibold">Bạn chọn</div>
                                    <div class="{{ $meta['is_chinese'] ? 'text-xl' : 'text-base' }} font-semibold text-rose-700 dark:text-rose-300 line-through">
                                        {{ $item['selected_word'] ?? 'Chưa chọn' }}
                                    </div>
                                    @if ($item['selected_phonetic'])
                                        <div class="text-xs text-slate-500 dark:text-slate-400">{{ $item['selected_phonetic'] }}</div>
                                    @endif
                                </div>
                            @endif

                            <div>
                                <div class="text-[11px] uppercase tracking-wider text-emerald-600 dark:text-emerald-400 font-semibold">Đáp án đúng</div>
                                <div class="{{ $meta['is_chinese'] ? 'text-2xl' : 'text-lg' }} font-bold text-emerald-700 dark:text-emerald-300">
                                    {{ $item['correct_word'] }}
                                </div>
                                @if ($item['correct_phonetic'])
                                    <div class="text-xs text-slate-600 dark:text-slate-300">{{ $item['correct_phonetic'] }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
