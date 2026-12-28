<?php

namespace App\Services;

use App\Models\Language;
use App\Models\Level;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\Topic;
use App\Models\User;
use App\Models\Vocabulary;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class QuizService
{
    public const DEFAULT_MAX_QUESTIONS = 20;
    public const SECONDS_PER_QUESTION = 30;

    public function __construct(
        private readonly GamificationService $gamificationService
    ) {}

    /**
     * Get cached catalog of languages, levels, topics, and available word counts.
     */
    public function getCatalog(): array
    {
        return Cache::remember(Language::CATALOG_CACHE_KEY, now()->addHours(6), function (): array {
            $languages = Language::query()
                ->with(['levels', 'topics'])
                ->orderBy('id')
                ->get();

            $countsByLevelTopic = Vocabulary::query()
                ->selectRaw('language_id, level_id, topic_id, COUNT(*) as total')
                ->groupBy('language_id', 'level_id', 'topic_id')
                ->get();

            $countsMap = [];
            $levelTotals = [];

            foreach ($countsByLevelTopic as $row) {
                $langId = (int) $row->language_id;
                $levelId = (int) $row->level_id;
                $topicId = (int) $row->topic_id;
                $total = (int) $row->total;

                $countsMap["{$langId}:{$levelId}:{$topicId}"] = $total;
                $levelTotals["{$langId}:{$levelId}"] = ($levelTotals["{$langId}:{$levelId}"] ?? 0) + $total;
            }

            return [
                'languages' => $languages->map(fn (Language $lang) => [
                    'id' => $lang->id,
                    'code' => $lang->code,
                    'name' => $lang->name,
                    'levels' => $lang->levels->map(fn (Level $level) => [
                        'id' => $level->id,
                        'code' => $level->code,
                        'name' => $level->name,
                        'sort_order' => $level->sort_order,
                    ])->values()->all(),
                    'topics' => $lang->topics->map(fn (Topic $topic) => [
                        'id' => $topic->id,
                        'name' => $topic->name,
                        'slug' => $topic->slug,
                    ])->values()->all(),
                ])->values()->all(),
                'counts' => $countsMap,
                'level_totals' => $levelTotals,
            ];
        });
    }

    /**
     * Generate a quiz without using ORDER BY RAND() and without leaking is_correct.
     */
    public function generateQuiz(
        int $languageId,
        int $levelId,
        ?int $topicId = null,
        ?array $specificVocabularyIds = null,
        int $maxQuestions = self::DEFAULT_MAX_QUESTIONS
    ): array {
        $language = Language::findOrFail($languageId);
        $level = Level::where('language_id', $language->id)->findOrFail($levelId);
        $topic = $topicId
            ? Topic::where('language_id', $language->id)->findOrFail($topicId)
            : null;

        if ($specificVocabularyIds !== null && count($specificVocabularyIds) > 0) {
            $candidateIds = Vocabulary::query()
                ->where('language_id', $language->id)
                ->whereIn('id', array_values(array_unique(array_map('intval', $specificVocabularyIds))))
                ->pluck('id')
                ->all();
        } else {
            $query = Vocabulary::query()
                ->where('language_id', $language->id)
                ->where('level_id', $level->id);

            if ($topic !== null) {
                $query->where('topic_id', $topic->id);
            }

            $candidateIds = $query->pluck('id')->all();
        }

        if (count($candidateIds) === 0) {
            return [
                'meta' => null,
                'questions' => [],
            ];
        }

        // Randomize in PHP (never ORDER BY RAND())
        shuffle($candidateIds);
        $selectedIds = array_slice($candidateIds, 0, $maxQuestions);

        $vocabularies = Vocabulary::query()
            ->whereIn('id', $selectedIds)
            ->get()
            ->shuffle()
            ->values();

        // Build distractor pool once to avoid N+1 queries
        $levelPool = Vocabulary::query()
            ->select(['id', 'topic_id', 'part_of_speech', 'word', 'phonetic'])
            ->where('language_id', $language->id)
            ->where('level_id', $level->id)
            ->get();

        $languageFallbackPool = collect();
        if ($levelPool->count() < 8) {
            $fallbackIds = Vocabulary::query()
                ->where('language_id', $language->id)
                ->where('level_id', '!=', $level->id)
                ->pluck('id')
                ->all();

            if (count($fallbackIds) > 0) {
                shuffle($fallbackIds);
                $languageFallbackPool = Vocabulary::query()
                    ->select(['id', 'topic_id', 'part_of_speech', 'word', 'phonetic'])
                    ->whereIn('id', array_slice($fallbackIds, 0, 60))
                    ->get();
            }
        }

        $questions = $vocabularies->map(function (Vocabulary $vocab) use ($levelPool, $languageFallbackPool): array {
            $distractors = $this->pickDistractors($vocab, $levelPool, $languageFallbackPool, 3);

            $options = collect([$vocab])
                ->concat($distractors)
                ->shuffle()
                ->values()
                ->map(fn (Vocabulary $opt) => [
                    'vocabulary_id' => $opt->id,
                    'word' => $opt->word,
                    'phonetic' => $opt->phonetic,
                ])
                ->all();

            return [
                'vocabulary_id' => $vocab->id,
                'meaning_vi' => $vocab->meaning_vi,
                'part_of_speech' => $vocab->part_of_speech,
                'options' => $options,
            ];
        })->all();

        $totalQuestions = count($questions);

        return [
            'meta' => [
                'language_id' => $language->id,
                'language_code' => $language->code,
                'language_name' => $language->name,
                'level_id' => $level->id,
                'level_code' => $level->code,
                'level_name' => $level->name,
                'topic_id' => $topic?->id,
                'topic_name' => $topic?->name ?? 'Tất cả chủ đề',
                'total_questions' => $totalQuestions,
                'time_limit_seconds' => $totalQuestions * self::SECONDS_PER_QUESTION,
                'is_chinese' => $language->code === 'zh',
                'is_retry' => $specificVocabularyIds !== null && count($specificVocabularyIds) > 0,
            ],
            'questions' => $questions,
        ];
    }

    /**
     * Pick 3 distractors from the same language/level, prioritizing same topic & part of speech.
     */
    private function pickDistractors(
        Vocabulary $target,
        Collection $levelPool,
        Collection $languageFallbackPool,
        int $count = 3
    ): Collection {
        $chosen = collect();
        $usedWords = [mb_strtolower($target->word) => true];
        $usedIds = [$target->id => true];

        $buckets = [
            // 1. Same topic + same part of speech
            $levelPool->filter(fn (Vocabulary $v) => $v->topic_id === $target->topic_id
                && filled($target->part_of_speech)
                && $v->part_of_speech === $target->part_of_speech),
            // 2. Same topic
            $levelPool->filter(fn (Vocabulary $v) => $v->topic_id === $target->topic_id),
            // 3. Same level + same part of speech
            $levelPool->filter(fn (Vocabulary $v) => filled($target->part_of_speech)
                && $v->part_of_speech === $target->part_of_speech),
            // 4. Same level
            $levelPool,
            // 5. Same language fallback
            $languageFallbackPool,
        ];

        foreach ($buckets as $bucket) {
            if ($chosen->count() >= $count) {
                break;
            }

            foreach ($bucket->shuffle() as $candidate) {
                if ($chosen->count() >= $count) {
                    break;
                }

                $wordKey = mb_strtolower($candidate->word);
                if (isset($usedIds[$candidate->id]) || isset($usedWords[$wordKey])) {
                    continue;
                }

                $usedIds[$candidate->id] = true;
                $usedWords[$wordKey] = true;
                $chosen->push($candidate);
            }
        }

        return $chosen;
    }

    /**
     * Grade a quiz submission entirely server-side and persist progress if authenticated.
     */
    public function gradeSubmission(
        array $submittedAnswers,
        int $languageId,
        int $levelId,
        ?int $topicId,
        int $durationSeconds,
        ?User $user = null
    ): array {
        $language = Language::findOrFail($languageId);
        $level = Level::where('language_id', $language->id)->findOrFail($levelId);
        $topic = $topicId
            ? Topic::where('language_id', $language->id)->find($topicId)
            : null;

        // Deduplicate submitted questions by vocabulary_id while keeping order
        $normalized = [];
        $allVocabIds = [];

        foreach ($submittedAnswers as $item) {
            $vocabId = (int) ($item['vocabulary_id'] ?? 0);
            if ($vocabId <= 0 || isset($normalized[$vocabId])) {
                continue;
            }

            $selectedId = isset($item['selected_vocabulary_id']) && $item['selected_vocabulary_id'] !== null && $item['selected_vocabulary_id'] !== ''
                ? (int) $item['selected_vocabulary_id']
                : null;

            $normalized[$vocabId] = $selectedId;
            $allVocabIds[$vocabId] = true;
            if ($selectedId !== null) {
                $allVocabIds[$selectedId] = true;
            }
        }

        $vocabMap = Vocabulary::query()
            ->whereIn('id', array_keys($allVocabIds))
            ->get()
            ->keyBy('id');

        $review = [];
        $wrongVocabularyIds = [];
        $correctCount = 0;
        $answerRows = [];

        foreach ($normalized as $vocabId => $selectedId) {
            /** @var Vocabulary|null $vocab */
            $vocab = $vocabMap->get($vocabId);
            if ($vocab === null || $vocab->language_id !== $language->id) {
                continue;
            }

            /** @var Vocabulary|null $selectedVocab */
            $selectedVocab = $selectedId !== null ? $vocabMap->get($selectedId) : null;
            if ($selectedVocab !== null && $selectedVocab->language_id !== $language->id) {
                $selectedVocab = null;
                $selectedId = null;
            }

            $isCorrect = $selectedVocab !== null && $selectedVocab->id === $vocab->id;
            if ($isCorrect) {
                $correctCount++;
            } else {
                $wrongVocabularyIds[] = $vocab->id;
            }

            $review[] = [
                'vocabulary_id' => $vocab->id,
                'meaning_vi' => $vocab->meaning_vi,
                'part_of_speech' => $vocab->part_of_speech,
                'correct_word' => $vocab->word,
                'correct_phonetic' => $vocab->phonetic,
                'selected_vocabulary_id' => $selectedVocab?->id,
                'selected_word' => $selectedVocab?->word,
                'selected_phonetic' => $selectedVocab?->phonetic,
                'is_correct' => $isCorrect,
            ];

            $answerRows[] = [
                'vocabulary_id' => $vocab->id,
                'selected_vocabulary_id' => $selectedVocab?->id,
                'is_correct' => $isCorrect,
            ];
        }

        $totalQuestions = count($review);
        $accuracy = $totalQuestions > 0 ? (int) round(($correctCount / $totalQuestions) * 100) : 0;
        $durationSeconds = max(0, $durationSeconds);

        $gamification = null;
        $attemptId = null;

        if ($user !== null && $totalQuestions > 0) {
            $attempt = DB::transaction(function () use (
                $user,
                $language,
                $level,
                $topic,
                $totalQuestions,
                $correctCount,
                $durationSeconds,
                $answerRows
            ): QuizAttempt {
                $attempt = QuizAttempt::create([
                    'user_id' => $user->id,
                    'language_id' => $language->id,
                    'level_id' => $level->id,
                    'topic_id' => $topic?->id,
                    'total_questions' => $totalQuestions,
                    'correct_answers' => $correctCount,
                    'duration_seconds' => $durationSeconds,
                    'completed_at' => now(),
                ]);

                $now = now();
                $rowsToInsert = array_map(fn (array $row) => [
                    'quiz_attempt_id' => $attempt->id,
                    'vocabulary_id' => $row['vocabulary_id'],
                    'selected_vocabulary_id' => $row['selected_vocabulary_id'],
                    'is_correct' => $row['is_correct'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ], $answerRows);

                QuizAttemptAnswer::insert($rowsToInsert);

                return $attempt;
            });

            $attemptId = $attempt->id;
            $gamification = $this->gamificationService->processCompletedAttempt($user->fresh(), $attempt);
        }

        return [
            'attempt_id' => $attemptId,
            'is_guest' => $user === null,
            'meta' => [
                'language_id' => $language->id,
                'language_code' => $language->code,
                'language_name' => $language->name,
                'level_id' => $level->id,
                'level_code' => $level->code,
                'level_name' => $level->name,
                'topic_id' => $topic?->id,
                'topic_name' => $topic?->name ?? 'Tất cả chủ đề',
                'is_chinese' => $language->code === 'zh',
            ],
            'summary' => [
                'total_questions' => $totalQuestions,
                'correct_answers' => $correctCount,
                'wrong_answers' => $totalQuestions - $correctCount,
                'accuracy' => $accuracy,
                'duration_seconds' => $durationSeconds,
            ],
            'wrong_vocabulary_ids' => $wrongVocabularyIds,
            'review' => $review,
            'gamification' => $gamification,
        ];
    }
}
