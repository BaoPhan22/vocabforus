<?php

namespace Tests\Feature;

use App\Models\Language;
use App\Models\Level;
use App\Models\QuizAttempt;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VocabForUsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_page_loads_with_languages_and_levels(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Vocab For Us');
        $response->assertSee('Tiếng Anh');
        $response->assertSee('Tiếng Trung');
    }

    public function test_guest_can_complete_quiz_without_leaking_answers_or_saving_history(): void
    {
        $en = Language::where('code', 'en')->firstOrFail();
        $a1 = Level::where('language_id', $en->id)->where('code', 'A1')->firstOrFail();

        $startResponse = $this->post(route('quiz.start'), [
            'language_id' => $en->id,
            'level_id' => $a1->id,
            'show_phonetic' => true,
        ]);

        $startResponse->assertRedirect(route('quiz.play'));

        $activeQuiz = session('active_quiz');
        $this->assertCount(20, $activeQuiz['questions']);
        $this->assertEquals(600, $activeQuiz['meta']['time_limit_seconds']);

        // Ensure is_correct is NEVER leaked in quiz payload
        foreach ($activeQuiz['questions'] as $question) {
            $this->assertCount(4, $question['options']);
            foreach ($question['options'] as $option) {
                $this->assertArrayNotHasKey('is_correct', $option);
            }
        }

        $this->get(route('quiz.play'))->assertStatus(200);

        $answers = array_map(fn (array $q) => [
            'vocabulary_id' => $q['vocabulary_id'],
            'selected_vocabulary_id' => $q['vocabulary_id'],
        ], $activeQuiz['questions']);

        $submitResponse = $this->postJson(route('quiz.submit'), [
            'language_id' => $en->id,
            'level_id' => $a1->id,
            'topic_id' => null,
            'duration_seconds' => 95,
            'answers' => $answers,
        ]);

        $submitResponse->assertOk()->assertJson(['redirect' => route('quiz.result')]);
        $this->assertSame(0, QuizAttempt::count());

        $resultResponse = $this->get(route('quiz.result'));
        $resultResponse->assertStatus(200);
        $resultResponse->assertSee('20/20');
        $resultResponse->assertSee('100%');
        $resultResponse->assertSee('chế độ khách');
    }

    public function test_authenticated_user_saves_attempt_updates_streak_quests_and_unlocks_achievements(): void
    {
        $user = User::where('email', 'user@vocabforus.test')->firstOrFail();
        $zh = Language::where('code', 'zh')->firstOrFail();
        $hsk1 = Level::where('language_id', $zh->id)->where('code', 'HSK1')->firstOrFail();

        $this->actingAs($user);

        $this->post(route('quiz.start'), [
            'language_id' => $zh->id,
            'level_id' => $hsk1->id,
        ])->assertRedirect(route('quiz.play'));

        $activeQuiz = session('active_quiz');
        $this->assertTrue($activeQuiz['meta']['is_chinese']);
        $this->assertCount(20, $activeQuiz['questions']);

        // Answer all 20 correctly in 80 seconds (unlocks first_quiz, perfect_score, speed_quiz)
        $answers = array_map(fn (array $q) => [
            'vocabulary_id' => $q['vocabulary_id'],
            'selected_vocabulary_id' => $q['vocabulary_id'],
        ], $activeQuiz['questions']);

        $this->postJson(route('quiz.submit'), [
            'language_id' => $zh->id,
            'level_id' => $hsk1->id,
            'topic_id' => null,
            'duration_seconds' => 80,
            'answers' => $answers,
        ])->assertOk();

        $user->refresh();
        $this->assertSame(1, $user->current_streak);
        $this->assertSame(1, $user->longest_streak);
        $this->assertSame(1, $user->quizAttempts()->count());

        $unlockedCodes = $user->achievements()->pluck('code')->all();
        $this->assertContains('first_quiz', $unlockedCodes);
        $this->assertContains('perfect_score', $unlockedCodes);
        $this->assertContains('speed_quiz', $unlockedCodes);

        // Dashboard renders cleanly
        $this->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Nhiệm vụ ngày hôm nay')
            ->assertSee('Bước chân đầu tiên');
    }

    public function test_only_admin_users_can_access_filament_admin_panel(): void
    {
        $user = User::where('email', 'user@vocabforus.test')->firstOrFail();
        $admin = User::where('email', 'admin@vocabforus.test')->firstOrFail();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($admin)->get('/admin')->assertStatus(200);
    }

    public function test_retry_wrong_words_creates_quiz_with_only_specified_words(): void
    {
        $en = Language::where('code', 'en')->firstOrFail();
        $a1 = Level::where('language_id', $en->id)->where('code', 'A1')->firstOrFail();
        $wrongIds = $en->vocabularies()->where('level_id', $a1->id)->limit(3)->pluck('id')->all();

        $this->post(route('quiz.start'), [
            'language_id' => $en->id,
            'level_id' => $a1->id,
            'vocabulary_ids' => $wrongIds,
        ])->assertRedirect(route('quiz.play'));

        $activeQuiz = session('active_quiz');
        $this->assertTrue($activeQuiz['meta']['is_retry']);
        $this->assertCount(3, $activeQuiz['questions']);
        $this->assertEquals(90, $activeQuiz['meta']['time_limit_seconds']);
    }
}
