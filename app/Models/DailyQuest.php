<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyQuest extends Model
{
    public const TYPE_COMPLETE_QUIZ = 'complete_quiz';
    public const TYPE_ACCURACY_80 = 'accuracy_80';
    public const TYPE_CORRECT_WORDS_30 = 'correct_words_30';

    protected $fillable = [
        'user_id',
        'quest_date',
        'quest_type',
        'title',
        'target_value',
        'current_value',
        'is_completed',
    ];

    protected function casts(): array
    {
        return [
            'quest_date' => 'date',
            'target_value' => 'integer',
            'current_value' => 'integer',
            'is_completed' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
