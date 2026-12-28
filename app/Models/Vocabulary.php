<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Vocabulary extends Model
{
    protected $fillable = [
        'language_id',
        'level_id',
        'topic_id',
        'word',
        'phonetic',
        'meaning_vi',
        'part_of_speech',
        'audio_url',
    ];

    protected static function booted(): void
    {
        $clearCache = static fn () => Cache::forget(Language::CATALOG_CACHE_KEY);
        static::saved($clearCache);
        static::deleted($clearCache);
    }

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function attemptAnswers(): HasMany
    {
        return $this->hasMany(QuizAttemptAnswer::class);
    }
}
