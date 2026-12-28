@extends('layouts.app')

@section('title', 'Làm bài Quiz — Vocab For Us')

@section('content')
<div
    x-data="quizPlayer(@js($quiz), '{{ route('quiz.submit') }}', '{{ csrf_token() }}')"
    x-init="init()"
    @keydown.window="handleKeydown($event)"
    class="max-w-3xl mx-auto space-y-5"
>
    <!-- Top Info Bar -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                <span class="px-2.5 py-1 rounded-full bg-indigo-50 dark:bg-indigo-500/15 text-indigo-700 dark:text-indigo-300" x-text="meta.language_name"></span>
                <span class="px-2.5 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300" x-text="meta.level_name"></span>
                <span class="px-2.5 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400" x-text="meta.is_retry ? 'Ôn lại từ sai' : meta.topic_name"></span>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <!-- Phonetic Toggle -->
            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                <span class="text-xs font-medium text-slate-600 dark:text-slate-300">Phiên âm</span>
                <input type="checkbox" x-model="showPhonetic" class="sr-only peer">
                <div class="relative w-9 h-5 bg-slate-300 dark:bg-slate-700 rounded-full peer peer-checked:bg-indigo-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-full"></div>
            </label>

            <!-- Countdown Timer -->
            <div
                :class="remainingSeconds <= 60
                    ? 'bg-rose-50 dark:bg-rose-500/15 text-rose-700 dark:text-rose-300 border-rose-200 dark:border-rose-500/30'
                    : 'bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 border-slate-200 dark:border-slate-700'"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border font-mono text-sm font-bold"
            >
                <span aria-hidden="true">⏱</span>
                <span x-text="formattedTimer"></span>
            </div>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="space-y-2">
        <div class="flex items-center justify-between text-xs font-medium text-slate-500 dark:text-slate-400">
            <span>Câu <strong class="text-slate-900 dark:text-white" x-text="currentIndex + 1"></strong> / <span x-text="questions.length"></span></span>
            <span>Đã chọn: <strong class="text-indigo-600 dark:text-indigo-400" x-text="answeredCount"></strong> / <span x-text="questions.length"></span></span>
        </div>
        <div class="h-2 w-full rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
            <div
                class="h-full bg-indigo-600 rounded-full transition-all duration-200"
                :style="`width: ${(answeredCount / questions.length) * 100}%`"
            ></div>
        </div>
    </div>

    <!-- Active Question Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-5 sm:p-8">
        <div class="text-center mb-7">
            <div class="inline-flex items-center gap-2 mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Chọn từ đúng với nghĩa tiếng Việt
                </span>
                <template x-if="currentQuestion.part_of_speech">
                    <span class="px-2 py-0.5 rounded-md bg-slate-100 dark:bg-slate-800 text-xs font-medium text-slate-600 dark:text-slate-300" x-text="currentQuestion.part_of_speech"></span>
                </template>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white leading-snug" x-text="currentQuestion.meaning_vi"></h2>
        </div>

        <!-- 4 Options (standard <button type="button"> for crisp iOS Safari touch response) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <template x-for="(option, optIdx) in currentQuestion.options" :key="option.vocabulary_id">
                <button
                    type="button"
                    @click="selectOption(option.vocabulary_id)"
                    :class="isSelected(option.vocabulary_id)
                        ? 'border-indigo-600 bg-indigo-50 dark:bg-indigo-500/20 ring-2 ring-indigo-600/25 text-indigo-950 dark:text-white'
                        : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 hover:border-indigo-400 dark:hover:border-indigo-500 text-slate-900 dark:text-slate-100'"
                    class="w-full p-4 sm:p-5 rounded-xl border text-left transition flex items-start gap-3.5 active:scale-[0.99] touch-manipulation"
                >
                    <span
                        :class="isSelected(option.vocabulary_id)
                            ? 'bg-indigo-600 text-white border-indigo-600'
                            : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-600'"
                        class="w-7 h-7 rounded-lg border flex items-center justify-center text-xs font-bold shrink-0 mt-0.5"
                        x-text="optIdx + 1"
                    ></span>
                    <div class="min-w-0 flex-1">
                        <div
                            :class="meta.is_chinese ? 'text-2xl sm:text-3xl font-semibold leading-tight tracking-wide' : 'text-lg sm:text-xl font-semibold'"
                            class="break-words"
                            x-text="option.word"
                        ></div>
                        <div
                            x-show="showPhonetic && option.phonetic"
                            class="mt-1 text-sm text-slate-500 dark:text-slate-400 font-normal"
                            x-text="option.phonetic"
                        ></div>
                    </div>
                </button>
            </template>
        </div>

        <!-- Navigation Buttons -->
        <div class="mt-7 pt-5 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between gap-3">
            <button
                type="button"
                @click="prevQuestion()"
                :disabled="currentIndex === 0"
                :class="currentIndex === 0 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-100 dark:hover:bg-slate-800'"
                class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-sm font-semibold text-slate-700 dark:text-slate-200 transition"
            >
                &larr; Câu trước
            </button>

            <div class="flex items-center gap-2.5">
                <button
                    type="button"
                    x-show="currentIndex < questions.length - 1"
                    @click="nextQuestion()"
                    class="px-5 py-2.5 rounded-xl bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-900 hover:opacity-90 text-sm font-semibold transition"
                >
                    Câu tiếp &rarr;
                </button>

                <button
                    type="button"
                    @click="requestSubmit()"
                    :disabled="submitting"
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition disabled:opacity-60"
                >
                    <span x-show="!submitting">Nộp bài</span>
                    <span x-show="submitting" x-cloak>Đang chấm...</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Question Navigator Map -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-sm p-4">
        <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 mb-3 flex items-center justify-between">
            <span>Danh sách câu hỏi</span>
            <span class="hidden sm:inline text-[11px] font-normal">Phím tắt: 1-4 chọn đáp án · &larr; &rarr; chuyển câu</span>
        </div>
        <div class="flex flex-wrap gap-2">
            <template x-for="(q, idx) in questions" :key="q.vocabulary_id">
                <button
                    type="button"
                    @click="currentIndex = idx"
                    :class="{
                        'ring-2 ring-indigo-600 ring-offset-2 dark:ring-offset-slate-900': currentIndex === idx,
                        'bg-indigo-600 text-white border-indigo-600': answers[q.vocabulary_id] !== null,
                        'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700': answers[q.vocabulary_id] === null
                    }"
                    class="w-9 h-9 rounded-lg border text-xs font-bold transition"
                    x-text="idx + 1"
                ></button>
            </template>
        </div>
    </div>

    <!-- Unanswered Confirmation Modal -->
    <div
        x-show="showConfirmModal"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm"
    >
        <div
            @click.away="showConfirmModal = false"
            class="w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl p-6"
        >
            <h3 class="text-lg font-bold text-slate-900 dark:text-white">
                Xác nhận nộp bài?
            </h3>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                Bạn vẫn còn <strong class="text-amber-600 dark:text-amber-400" x-text="unansweredCount"></strong> câu chưa chọn đáp án. Những câu chưa chọn sẽ bị tính là sai.
            </p>
            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button
                    type="button"
                    @click="showConfirmModal = false"
                    class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition"
                >
                    Làm tiếp
                </button>
                <button
                    type="button"
                    @click="submitQuiz()"
                    class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition"
                >
                    Vẫn nộp bài
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function quizPlayer(quiz, submitUrl, csrfToken) {
        const initialAnswers = {};
        for (const q of quiz.questions) {
            initialAnswers[q.vocabulary_id] = null;
        }

        return {
            meta: quiz.meta,
            questions: quiz.questions,
            answers: initialAnswers,
            showPhonetic: Boolean(quiz.show_phonetic),
            currentIndex: 0,
            totalTime: quiz.meta.time_limit_seconds,
            remainingSeconds: quiz.meta.time_limit_seconds,
            startedAtMs: Date.now(),
            timerId: null,
            showConfirmModal: false,
            submitting: false,

            init() {
                this.startedAtMs = Date.now();
                this.timerId = setInterval(() => {
                    if (this.submitting) return;
                    const elapsed = Math.floor((Date.now() - this.startedAtMs) / 1000);
                    this.remainingSeconds = Math.max(0, this.totalTime - elapsed);
                    if (this.remainingSeconds <= 0) {
                        clearInterval(this.timerId);
                        this.submitQuiz();
                    }
                }, 500);
            },

            get currentQuestion() {
                return this.questions[this.currentIndex];
            },

            get answeredCount() {
                return Object.values(this.answers).filter(v => v !== null).length;
            },

            get unansweredCount() {
                return this.questions.length - this.answeredCount;
            },

            get formattedTimer() {
                const mins = String(Math.floor(this.remainingSeconds / 60)).padStart(2, '0');
                const secs = String(this.remainingSeconds % 60).padStart(2, '0');
                return `${mins}:${secs}`;
            },

            isSelected(optionVocabId) {
                return this.answers[this.currentQuestion.vocabulary_id] === optionVocabId;
            },

            selectOption(optionVocabId) {
                if (this.submitting) return;
                this.answers[this.currentQuestion.vocabulary_id] = optionVocabId;
            },

            prevQuestion() {
                if (this.currentIndex > 0) this.currentIndex--;
            },

            nextQuestion() {
                if (this.currentIndex < this.questions.length - 1) this.currentIndex++;
            },

            handleKeydown(event) {
                if (this.showConfirmModal || this.submitting) return;
                if (['INPUT', 'TEXTAREA'].includes(event.target.tagName)) return;

                if (['1', '2', '3', '4'].includes(event.key)) {
                    const idx = Number(event.key) - 1;
                    const option = this.currentQuestion.options[idx];
                    if (option) {
                        event.preventDefault();
                        this.selectOption(option.vocabulary_id);
                    }
                } else if (event.key === 'ArrowRight') {
                    event.preventDefault();
                    this.nextQuestion();
                } else if (event.key === 'ArrowLeft') {
                    event.preventDefault();
                    this.prevQuestion();
                }
            },

            requestSubmit() {
                if (this.submitting) return;
                if (this.unansweredCount > 0) {
                    this.showConfirmModal = true;
                } else {
                    this.submitQuiz();
                }
            },

            async submitQuiz() {
                if (this.submitting) return;
                this.submitting = true;
                this.showConfirmModal = false;
                if (this.timerId) clearInterval(this.timerId);

                const durationSeconds = Math.min(
                    this.totalTime,
                    Math.max(1, Math.round((Date.now() - this.startedAtMs) / 1000))
                );

                const payload = {
                    language_id: this.meta.language_id,
                    level_id: this.meta.level_id,
                    topic_id: this.meta.topic_id,
                    duration_seconds: durationSeconds,
                    answers: this.questions.map(q => ({
                        vocabulary_id: q.vocabulary_id,
                        selected_vocabulary_id: this.answers[q.vocabulary_id]
                    }))
                };

                try {
                    const response = await fetch(submitUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify(payload)
                    });

                    if (!response.ok) {
                        throw new Error('Submit failed');
                    }

                    const data = await response.json();
                    window.location.href = data.redirect;
                } catch (error) {
                    this.submitting = false;
                    alert('Có lỗi khi nộp bài. Vui lòng thử lại.');
                }
            }
        };
    }
</script>
@endsection
