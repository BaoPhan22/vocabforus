<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Level extends Model
{
    protected $fillable = [
        'language_id',
        'code',
        'name',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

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

    public function vocabularies(): HasMany
    {
        return $this->hasMany(Vocabulary::class);
    }

    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
