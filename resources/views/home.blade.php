@extends('layouts.app')

@section('title', 'Vocab For Us — Chọn bài luyện từ vựng')

@section('content')
<div
    x-data="quizSetup(@js($catalog))"
    class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
>
    <!-- Main Quiz Setup Card -->
    <section class="lg:col-span-8 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-5 sm:p-7">
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 dark:text-white">
                Bắt đầu luyện từ vựng
            </h1>
            <p class="mt-1.5 text-sm text-slate-500 dark:text-slate-400">
                Chọn ngôn ngữ, cấp độ và chủ đề để tạo đề trắc nghiệm nhanh tối đa 20 câu.
            </p>
        </div>

        <form method="POST" action="{{ route('quiz.start') }}" class="space-y-6">
            @csrf
            <input type="hidden" name="language_id" :value="selectedLanguageId">
            <input type="hidden" name="level_id" :value="selectedLevelId">
            <input type="hidden" name="topic_id" :value="selectedTopicId ?? ''">

            <!-- Step 1: Language -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2.5">
                    1. Chọn ngôn ngữ
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <template x-for="lang in catalog.languages" :key="lang.id">
                        <button
                            type="button"
                            @click="selectLanguage(lang.id)"
                            :class="selectedLanguageId === lang.id
                                ? 'border-indigo-600 bg-indigo-50/70 dark:bg-indigo-500/15 ring-2 ring-indigo-600/20'
                                : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 bg-white dark:bg-slate-800/50'"
                            class="flex items-center justify-between p-4 rounded-xl border text-left transition"
                        >
                            <div class="flex items-center gap-3">
                                <span class="text-2xl" x-text="lang.code === 'zh' ? '🇨🇳' : '🇬🇧'"></span>
                                <div>
                                    <div class="font-semibold text-slate-900 dark:text-white" x-text="lang.name"></div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400" x-text="lang.code === 'zh' ? 'HSK 1 – HSK 6 · Pinyin' : 'A1 – C2 · Phiên âm IPA'"></div>
                                </div>
                            </div>
                            <span
                                x-show="selectedLanguageId === lang.id"
                                class="flex h-5 w-5 items-center justify-center rounded-full bg-indigo-600 text-white text-xs"
                            >✓</span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Step 2: Level -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2.5">
                    2. Chọn cấp độ (Level)
                </label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                    <template x-for="level in currentLevels" :key="level.id">
                        <button
                            type="button"
                            @click="selectLevel(level.id)"
                            :class="selectedLevelId === level.id
                                ? 'border-indigo-600 bg-indigo-600 text-white shadow-sm'
                                : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/60 text-slate-800 dark:text-slate-200 hover:border-indigo-400 dark:hover:border-indigo-500'"
                            class="px-3.5 py-3 rounded-xl border text-left transition flex items-center justify-between gap-2"
                        >
                            <span class="font-semibold text-sm" x-text="level.name"></span>
                            <span
                                :class="selectedLevelId === level.id
                                    ? 'bg-white/20 text-white'
                                    : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'"
                                class="text-xs px-2 py-0.5 rounded-full font-medium shrink-0"
                                x-text="getLevelTotal(level.id) + ' từ'"
                            ></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Step 3: Topic -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2.5">
                    3. Chọn chủ đề
                </label>
                <div class="flex flex-wrap gap-2">
                    <button
                        type="button"
                        @click="selectedTopicId = null"
                        :class="selectedTopicId === null
                            ? 'border-indigo-600 bg-indigo-50 dark:bg-indigo-500/20 text-indigo-700 dark:text-indigo-300 font-semibold'
                            : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/60 text-slate-700 dark:text-slate-300 hover:border-slate-300 dark:hover:border-slate-600'"
                        class="px-3.5 py-2 rounded-xl border text-sm transition inline-flex items-center gap-2"
                    >
                        <span>Tất cả chủ đề</span>
                        <span class="text-xs opacity-75" x-text="'(' + getLevelTotal(selectedLevelId) + ')'"></span>
                    </button>

                    <template x-for="topic in currentTopics" :key="topic.id">
                        <button
                            type="button"
                            @click="selectedTopicId = topic.id"
                            :class="selectedTopicId === topic.id
                                ? 'border-indigo-600 bg-indigo-50 dark:bg-indigo-500/20 text-indigo-700 dark:text-indigo-300 font-semibold'
                                : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/60 text-slate-700 dark:text-slate-300 hover:border-slate-300 dark:hover:border-slate-600'"
                            class="px-3.5 py-2 rounded-xl border text-sm transition inline-flex items-center gap-2"
                        >
                            <span x-text="topic.name"></span>
                            <span class="text-xs opacity-75" x-text="'(' + getTopicCount(topic.id) + ')'"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Phonetic Toggle -->
            <div class="flex items-center justify-between gap-4 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/80">
                <div>
                    <div class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                        Hiện phiên âm (IPA / Pinyin) trong lúc làm bài
                    </div>
                    <div class="text-xs text-slate-500 dark:text-slate-400">
                        Bạn vẫn có thể bật hoặc tắt nhanh bất kỳ lúc nào khi đang làm bài.
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="hidden" name="show_phonetic" value="0">
                    <input type="checkbox" name="show_phonetic" value="1" x-model="showPhonetic" class="sr-only peer">
                    <div class="w-11 h-6 bg-slate-300 dark:bg-slate-700 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-indigo-500 rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                </label>
            </div>

            <!-- Summary & Start Button -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2 border-t border-slate-200 dark:border-slate-800">
                <div class="text-sm">
                    <template x-if="availableCount > 0">
                        <div class="space-y-0.5">
                            <p class="font-semibold text-emerald-700 dark:text-emerald-400">
                                Hiện có <span x-text="availableCount"></span> từ phù hợp
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                Đề sẽ gồm <span class="font-medium text-slate-700 dark:text-slate-200" x-text="questionCount"></span> câu ·
                                Thời gian: <span class="font-medium text-slate-700 dark:text-slate-200" x-text="formattedDuration"></span>
                            </p>
                        </div>
                    </template>
                    <template x-if="availableCount === 0">
                        <p class="font-medium text-amber-600 dark:text-amber-400">
                            Chưa có từ vựng nào cho bộ lọc này. Hãy thử chọn cấp độ khác (VD: A1 hoặc HSK 1).
                        </p>
                    </template>
                </div>

                <button
                    type="submit"
                    :disabled="availableCount === 0"
                    :class="availableCount === 0
                        ? 'bg-slate-300 dark:bg-slate-700 text-slate-500 cursor-not-allowed'
                        : 'bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm hover:shadow'"
                    class="px-7 py-3 rounded-xl font-semibold text-sm transition inline-flex items-center justify-center gap-2 shrink-0"
                >
                    <span>Bắt đầu làm bài</span>
                    <span aria-hidden="true">&rarr;</span>
                </button>
            </div>
        </form>
    </section>

    <!-- Side Panel: Streak & Quests (Auth) or Guest Callout -->
    <aside class="lg:col-span-4 space-y-5">
        @auth
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-slate-900 dark:text-white">Tiến độ hôm nay</h2>
                    <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                        Xem chi tiết &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-3 mb-5">
                    <div class="p-3.5 rounded-xl bg-orange-50 dark:bg-orange-500/10 border border-orange-200/70 dark:border-orange-500/20">
                        <div class="text-xs text-orange-700 dark:text-orange-300 font-medium">Streak hiện tại</div>
                        <div class="mt-1 text-2xl font-bold text-orange-600 dark:text-orange-400">
                            🔥 {{ auth()->user()->current_streak }}
                        </div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-indigo-50 dark:bg-indigo-500/10 border border-indigo-200/70 dark:border-indigo-500/20">
                        <div class="text-xs text-indigo-700 dark:text-indigo-300 font-medium">Kỷ lục dài nhất</div>
                        <div class="mt-1 text-2xl font-bold text-indigo-600 dark:text-indigo-400">
                            🏆 {{ auth()->user()->longest_streak }}
                        </div>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-400">Nhiệm vụ ngày</div>
                    @foreach ($dailyQuests as $quest)
                        @php
                            $pct = $quest->target_value > 0 ? min(100, (int) round(($quest->current_value / $quest->target_value) * 100)) : 0;
                        @endphp
                        <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/70">
                            <div class="flex items-start justify-between gap-2 text-xs">
                                <span class="font-medium {{ $quest->is_completed ? 'line-through text-slate-400' : 'text-slate-700 dark:text-slate-200' }}">
                                    {{ $quest->title }}
                                </span>
                                <span class="font-semibold shrink-0 {{ $quest->is_completed ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-500 dark:text-slate-400' }}">
                                    {{ $quest->is_completed ? 'Xong ✓' : "{$quest->current_value}/{$quest->target_value}" }}
                                </span>
                            </div>
                            <div class="mt-2 h-1.5 w-full rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
                                <div class="h-full rounded-full transition-all {{ $quest->is_completed ? 'bg-emerald-500' : 'bg-indigo-500' }}" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-5">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-indigo-50 dark:bg-indigo-500/15 text-indigo-700 dark:text-indigo-300 text-xs font-semibold mb-3">
                    <span>👋</span>
                    <span>Chế độ khách</span>
                </div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                    Làm thử ngay không cần đăng nhập
                </h2>
                <p class="mt-1.5 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                    Bạn có thể luyện tập tự do ngay bây giờ. Đăng nhập để lưu lịch sử làm bài, tích lũy chuỗi Streak, hoàn thành nhiệm vụ ngày và mở khóa huy hiệu!
                </p>
                <div class="mt-4 flex flex-col gap-2">
                    <a href="{{ route('auth.google.redirect') }}"
                       class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-700 transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M23.745 12.27c0-.79-.07-1.54-.19-2.27h-11.3v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z"/>
                            <path fill="#34A853" d="M12.255 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96h-3.98v3.09C3.515 21.3 7.565 24 12.255 24z"/>
                            <path fill="#FBBC05" d="M5.525 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62h-3.98a11.86 11.86 0 000 10.76l3.98-3.09z"/>
                            <path fill="#EA4335" d="M12.255 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C18.205 1.19 15.495 0 12.255 0c-4.69 0-8.74 2.7-10.71 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z"/>
                        </svg>
                        <span>Đăng nhập với Google</span>
                    </a>
                    <a href="{{ route('login') }}"
                       class="w-full text-center px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition">
                        Đăng nhập bằng Email
                    </a>
                </div>
            </div>
        @endauth

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-5 text-xs text-slate-600 dark:text-slate-400 space-y-2">
            <div class="font-semibold text-sm text-slate-900 dark:text-white">Mẹo làm bài nhanh</div>
            <p>• Trên máy tính, nhấn phím <kbd class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-mono">1</kbd>–<kbd class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-mono">4</kbd> để chọn đáp án.</p>
            <p>• Nhấn phím <kbd class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-mono">&larr;</kbd> / <kbd class="px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-mono">&rarr;</kbd> để chuyển qua lại giữa các câu.</p>
            <p>• Sau khi nộp bài, bạn có thể bấm <strong>Làm lại các từ sai</strong> để ôn tập tức thì.</p>
        </div>
    </aside>
</div>

<script>
    function quizSetup(catalog) {
        const firstLang = catalog.languages[0] || null;
        const firstLevel = firstLang && firstLang.levels[0] ? firstLang.levels[0].id : null;

        return {
            catalog,
            selectedLanguageId: firstLang ? firstLang.id : null,
            selectedLevelId: firstLevel,
            selectedTopicId: null,
            showPhonetic: true,

            get currentLanguage() {
                return this.catalog.languages.find(l => l.id === this.selectedLanguageId) || null;
            },
            get currentLevels() {
                return this.currentLanguage ? this.currentLanguage.levels : [];
            },
            get currentTopics() {
                return this.currentLanguage ? this.currentLanguage.topics : [];
            },
            selectLanguage(langId) {
                this.selectedLanguageId = langId;
                this.selectedTopicId = null;
                const lang = this.catalog.languages.find(l => l.id === langId);
                if (lang && lang.levels.length > 0) {
                    // Pick first level that has words, otherwise first level
                    const nonEmpty = lang.levels.find(lv => this.getLevelTotal(lv.id) > 0);
                    this.selectedLevelId = nonEmpty ? nonEmpty.id : lang.levels[0].id;
                } else {
                    this.selectedLevelId = null;
                }
            },
            selectLevel(levelId) {
                this.selectedLevelId = levelId;
            },
            getLevelTotal(levelId) {
                if (!this.selectedLanguageId || !levelId) return 0;
                return this.catalog.level_totals[`${this.selectedLanguageId}:${levelId}`] || 0;
            },
            getTopicCount(topicId) {
                if (!this.selectedLanguageId || !this.selectedLevelId || !topicId) return 0;
                return this.catalog.counts[`${this.selectedLanguageId}:${this.selectedLevelId}:${topicId}`] || 0;
            },
            get availableCount() {
                if (this.selectedTopicId === null) {
                    return this.getLevelTotal(this.selectedLevelId);
                }
                return this.getTopicCount(this.selectedTopicId);
            },
            get questionCount() {
                return Math.min(20, this.availableCount);
            },
            get formattedDuration() {
                const secs = this.questionCount * 30;
                const mins = Math.floor(secs / 60);
                const rem = secs % 60;
                return rem === 0 ? `${mins} phút` : `${mins} phút ${rem} giây`;
            }
        };
    }
</script>
@endsection
