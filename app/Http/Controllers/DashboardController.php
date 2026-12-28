<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Services\GamificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, GamificationService $gamificationService): View
    {
        $user = $request->user();
        $dailyQuests = $gamificationService->ensureDailyQuests($user);

        $unlockedMap = $user->userAchievements()
            ->pluck('unlocked_at', 'achievement_id');

        $achievements = Achievement::query()
            ->orderBy('id')
            ->get()
            ->map(function (Achievement $achievement) use ($unlockedMap): array {
                $unlockedAt = $unlockedMap->get($achievement->id);

                return [
                    'id' => $achievement->id,
                    'code' => $achievement->code,
                    'name' => $achievement->name,
                    'description' => $achievement->description,
                    'icon' => $achievement->icon,
                    'unlocked' => $unlockedAt !== null,
                    'unlocked_at' => $unlockedAt,
                ];
            });

        $recentAttempts = $user->quizAttempts()
            ->with(['language', 'level', 'topic'])
            ->latest('completed_at')
            ->limit(15)
            ->get();

        $statsRow = $user->quizAttempts()
            ->selectRaw('COUNT(*) as total_attempts, COALESCE(SUM(correct_answers), 0) as total_correct, COALESCE(SUM(total_questions), 0) as total_questions')
            ->first();

        $totalAttempts = (int) ($statsRow->total_attempts ?? 0);
        $totalCorrect = (int) ($statsRow->total_correct ?? 0);
        $totalQuestions = (int) ($statsRow->total_questions ?? 0);
        $averageAccuracy = $totalQuestions > 0 ? (int) round(($totalCorrect / $totalQuestions) * 100) : 0;

        return view('dashboard', [
            'user' => $user,
            'dailyQuests' => $dailyQuests,
            'achievements' => $achievements,
            'recentAttempts' => $recentAttempts,
            'stats' => [
                'total_attempts' => $totalAttempts,
                'total_correct' => $totalCorrect,
                'average_accuracy' => $averageAccuracy,
            ],
        ]);
    }
}
