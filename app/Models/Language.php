<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Language extends Model
{
    public const CATALOG_CACHE_KEY = 'vocab_for_us:catalog';

    protected $fillable = [
        'code',
        'name',
    ];

    protected static function booted(): void
    {
        $clearCache = static fn () => Cache::forget(self::CATALOG_CACHE_KEY);
        static::saved($clearCache);
        static::deleted($clearCache);
    }

    public function levels(): HasMany
    {
        return $this->hasMany(Level::class)->orderBy('sort_order');
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class)->orderBy('name');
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
