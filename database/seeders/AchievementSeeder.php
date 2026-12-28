<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            [
                'code' => 'first_quiz',
                'name' => 'Bước chân đầu tiên',
                'description' => 'Hoàn thành bài quiz từ vựng đầu tiên.',
                'icon' => '🎯',
                'condition_type' => 'quizzes_completed',
                'condition_value' => 1,
            ],
            [
                'code' => 'perfect_score',
                'name' => 'Hoàn hảo',
                'description' => 'Đạt 100% độ chính xác trong một bài quiz từ 10 câu trở lên.',
                'icon' => '💯',
                'condition_type' => 'perfect_quiz',
                'condition_value' => 10,
            ],
            [
                'code' => 'streak_3',
                'name' => 'Chăm chỉ 3 ngày',
                'description' => 'Duy trì chuỗi học tập 3 ngày liên tiếp.',
                'icon' => '🔥',
                'condition_type' => 'streak_days',
                'condition_value' => 3,
            ],
            [
                'code' => 'streak_7',
                'name' => 'Kiên trì 7 ngày',
                'description' => 'Duy trì chuỗi học tập 7 ngày liên tiếp.',
                'icon' => '⚡',
                'condition_type' => 'streak_days',
                'condition_value' => 7,
            ],
            [
                'code' => 'speed_quiz',
                'name' => 'Tốc độ',
                'description' => 'Hoàn thành bài 20 câu dưới 2 phút với độ chính xác từ 80% trở lên.',
                'icon' => '🚀',
                'condition_type' => 'speed_quiz',
                'condition_value' => 120,
            ],
            [
                'code' => 'correct_50',
                'name' => 'Người mới',
                'description' => 'Trả lời đúng tích lũy 50 từ vựng.',
                'icon' => '🌱',
                'condition_type' => 'total_correct_words',
                'condition_value' => 50,
            ],
            [
                'code' => 'correct_200',
                'name' => 'Học giả',
                'description' => 'Trả lời đúng tích lũy 200 từ vựng.',
                'icon' => '🎓',
                'condition_type' => 'total_correct_words',
                'condition_value' => 200,
            ],
        ];

        foreach ($achievements as $data) {
            Achievement::updateOrCreate(
                ['code' => $data['code']],
                $data
            );
        }
    }
}
