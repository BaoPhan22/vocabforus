<?php

namespace App\Services;

use App\Models\Achievement;
use App\Models\DailyQuest;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Models\UserAchievement;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class GamificationService
{
    /**
     * Ensure today's 3 fixed daily quests exist for the user and return them.
     */
    public function ensureDailyQuests(User $user, ?Carbon $date = null): Collection
    {
        $questDate = ($date ?? today())->toDateString();

        $definitions = [
            [
                'quest_type' => DailyQuest::TYPE_COMPLETE_QUIZ,
                'title' => 'Hoàn thành 1 bài quiz bất kỳ',
                'target_value' => 1,
            ],
            [
                'quest_type' => DailyQuest::TYPE_ACCURACY_80,
                'title' => 'Đạt độ chính xác từ 80% trở lên trong 1 bài quiz',
                'target_value' => 1,
            ],
            [
                'quest_type' => DailyQuest::TYPE_CORRECT_WORDS_30,
                'title' => 'Trả lời đúng tổng cộng 30 từ trong ngày',
                'target_value' => 30,
            ],
        ];

        $quests = collect();

        foreach ($definitions as $def) {
            $quest = DailyQuest::query()
                ->where('user_id', $user->id)
                ->whereDate('quest_date', $questDate)
                ->where('quest_type', $def['quest_type'])
                ->first();

            if (! $quest) {
                $quest = DailyQuest::create([
                    'user_id' => $user->id,
                    'quest_date' => $questDate,
                    'quest_type' => $def['quest_type'],
                    'title' => $def['title'],
                    'target_value' => $def['target_value'],
                    'current_value' => 0,
                    'is_completed' => false,
                ]);
            }

            $quests->push($quest);
        }

        return $quests;
    }

    /**
     * Update streak, daily quests, and achievements after a user finishes a quiz.
     */
    public function processCompletedAttempt(User $user, QuizAttempt $attempt): array
    {
        $streakInfo = $this->updateStreak($user);
        $completedQuests = $this->updateDailyQuests($user, $attempt);
        $unlockedAchievements = $this->checkAndUnlockAchievements($user, $attempt);

        return [
            'streak' => $streakInfo,
            'completed_quests' => $completedQuests,
            'unlocked_achievements' => $unlockedAchievements,
        ];
    }

    private function updateStreak(User $user): array
    {
        $today = today();
        $previousStreak = (int) $user->current_streak;
        $lastDate = $user->last_study_date;
        $increased = false;

        if ($lastDate === null) {
            $user->current_streak = 1;
            $increased = true;
        } elseif ($lastDate->isSameDay($today)) {
            $user->current_streak = max(1, $previousStreak);
        } elseif ($lastDate->isYesterday()) {
            $user->current_streak = $previousStreak + 1;
            $increased = true;
        } else {
            $user->current_streak = 1;
            $increased = true;
        }

        if ($user->current_streak > $user->longest_streak) {
            $user->longest_streak = $user->current_streak;
        }

        $user->last_study_date = $today;
        $user->save();

        return [
            'current_streak' => $user->current_streak,
            'longest_streak' => $user->longest_streak,
            'increased' => $increased,
        ];
    }

    private function updateDailyQuests(User $user, QuizAttempt $attempt): array
    {
        $quests = $this->ensureDailyQuests($user);
        $newlyCompleted = [];

        foreach ($quests as $quest) {
            $wasCompleted = (bool) $quest->is_completed;

            if ($quest->quest_type === DailyQuest::TYPE_COMPLETE_QUIZ) {
                $quest->current_value = min($quest->target_value, $quest->current_value + 1);
            } elseif ($quest->quest_type === DailyQuest::TYPE_ACCURACY_80) {
                if ($attempt->accuracy >= 80) {
                    $quest->current_value = $quest->target_value;
                }
            } elseif ($quest->quest_type === DailyQuest::TYPE_CORRECT_WORDS_30) {
                $quest->current_value = min($quest->target_value, $quest->current_value + $attempt->correct_answers);
            }

            if ($quest->current_value >= $quest->target_value) {
                $quest->is_completed = true;
            }

            $quest->save();

            if (! $wasCompleted && $quest->is_completed) {
                $newlyCompleted[] = [
                    'id' => $quest->id,
                    'title' => $quest->title,
                    'quest_type' => $quest->quest_type,
                ];
            }
        }

        return $newlyCompleted;
    }

    private function checkAndUnlockAchievements(User $user, QuizAttempt $attempt): array
    {
        $unlockedIds = UserAchievement::query()
            ->where('user_id', $user->id)
            ->pluck('achievement_id')
            ->all();

        $lockedAchievements = Achievement::query()
            ->when(count($unlockedIds) > 0, fn ($q) => $q->whereNotIn('id', $unlockedIds))
            ->get();

        if ($lockedAchievements->isEmpty()) {
            return [];
        }

        $quizzesCount = null;
        $totalCorrectWords = null;
        $newlyUnlocked = [];

        foreach ($lockedAchievements as $achievement) {
            $achieved = match ($achievement->condition_type) {
                'quizzes_completed' => ($quizzesCount ??= $user->quizAttempts()->count()) >= $achievement->condition_value,
                'perfect_quiz' => $attempt->total_questions >= $achievement->condition_value
                    && $attempt->correct_answers === $attempt->total_questions,
                'streak_days' => $user->current_streak >= $achievement->condition_value,
                'speed_quiz' => $attempt->total_questions >= 20
                    && $attempt->duration_seconds <= $achievement->condition_value
                    && $attempt->accuracy >= 80,
                'total_correct_words' => ($totalCorrectWords ??= (int) $user->quizAttempts()->sum('correct_answers')) >= $achievement->condition_value,
                default => false,
            };

            if ($achieved) {
                UserAchievement::create([
                    'user_id' => $user->id,
                    'achievement_id' => $achievement->id,
                    'unlocked_at' => now(),
                ]);

                $newlyUnlocked[] = [
                    'id' => $achievement->id,
                    'code' => $achievement->code,
                    'name' => $achievement->name,
                    'description' => $achievement->description,
                    'icon' => $achievement->icon,
                ];
            }
        }

        return $newlyUnlocked;
    }
}
