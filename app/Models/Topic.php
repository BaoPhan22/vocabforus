<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Topic extends Model
{
    protected $fillable = [
        'language_id',
        'name',
        'slug',
    ];

    protected static function booted(): void
    {
        static::saving(static function (Topic $topic): void {
            if (blank($topic->slug) && filled($topic->name)) {
                $topic->slug = Str::slug($topic->name);
            }
        });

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
