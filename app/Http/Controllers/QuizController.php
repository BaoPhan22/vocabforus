<?php

namespace App\Http\Controllers;

use App\Http\Requests\StartQuizRequest;
use App\Http\Requests\SubmitQuizRequest;
use App\Services\QuizService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function start(StartQuizRequest $request, QuizService $quizService): RedirectResponse
    {
        $validated = $request->validated();

        $quiz = $quizService->generateQuiz(
            languageId: (int) $validated['language_id'],
            levelId: (int) $validated['level_id'],
            topicId: isset($validated['topic_id']) ? (int) $validated['topic_id'] : null,
            specificVocabularyIds: $validated['vocabulary_ids'] ?? null,
        );

        if (count($quiz['questions']) === 0) {
            return redirect()
                ->route('home')
                ->with('error', 'Chưa có từ vựng nào phù hợp với bộ lọc bạn đã chọn. Vui lòng chọn cấp độ hoặc chủ đề khác.');
        }

        $quiz['show_phonetic'] = (bool) ($validated['show_phonetic'] ?? true);

        $request->session()->put('active_quiz', $quiz);

        return redirect()->route('quiz.play');
    }

    public function play(Request $request): View|RedirectResponse
    {
        $quiz = $request->session()->get('active_quiz');

        if (! is_array($quiz) || empty($quiz['questions'])) {
            return redirect()->route('home');
        }

        return view('quiz.play', [
            'quiz' => $quiz,
        ]);
    }

    public function submit(SubmitQuizRequest $request, QuizService $quizService): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $result = $quizService->gradeSubmission(
            submittedAnswers: $validated['answers'],
            languageId: (int) $validated['language_id'],
            levelId: (int) $validated['level_id'],
            topicId: isset($validated['topic_id']) ? (int) $validated['topic_id'] : null,
            durationSeconds: (int) $validated['duration_seconds'],
            user: $request->user(),
        );

        $request->session()->forget('active_quiz');
        $request->session()->put('last_quiz_result', $result);

        if ($request->expectsJson()) {
            return response()->json([
                'redirect' => route('quiz.result'),
            ]);
        }

        return redirect()->route('quiz.result');
    }

    public function result(Request $request): View|RedirectResponse
    {
        $result = $request->session()->get('last_quiz_result');

        if (! is_array($result)) {
            return redirect()->route('home');
        }

        return view('quiz.result', [
            'result' => $result,
        ]);
    }
}
