<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@vocabforus.test'],
            [
                'name' => 'Quản trị viên',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_admin' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@vocabforus.test'],
            [
                'name' => 'Học viên mẫu',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_admin' => false,
            ]
        );

        $this->call([
            VocabularySeeder::class,
            ExpandedVocabularySeeder::class,
            AchievementSeeder::class,
        ]);
    }
}
