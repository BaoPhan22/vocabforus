<?php

namespace App\Http\Controllers;

use App\Services\GamificationService;
use App\Services\QuizService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request, QuizService $quizService, GamificationService $gamificationService): View
    {
        $catalog = $quizService->getCatalog();
        $user = $request->user();
        $dailyQuests = $user ? $gamificationService->ensureDailyQuests($user) : collect();

        return view('home', [
            'catalog' => $catalog,
            'dailyQuests' => $dailyQuests,
        ]);
    }
}
