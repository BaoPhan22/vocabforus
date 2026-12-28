<?php

namespace App\Filament\Widgets;

use App\Models\QuizAttempt;
use App\Models\User;
use App\Models\Vocabulary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VocabStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalVocabularies = Vocabulary::count();
        $totalUsers = User::count();
        $todayAttempts = QuizAttempt::whereDate('completed_at', today())->count();

        return [
            Stat::make('Tổng số từ vựng', number_format($totalVocabularies))
                ->description('Từ vựng hiện có trong hệ thống')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('primary'),
            Stat::make('Tổng người dùng', number_format($totalUsers))
                ->description('Tài khoản đã đăng ký')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
            Stat::make('Lượt làm bài hôm nay', number_format($todayAttempts))
                ->description('Bài quiz hoàn thành trong ngày')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('warning'),
        ];
    }
}
