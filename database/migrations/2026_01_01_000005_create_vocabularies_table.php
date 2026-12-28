<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vocabularies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('language_id')->constrained()->cascadeOnDelete();
            $table->foreignId('level_id')->constrained()->cascadeOnDelete();
            $table->foreignId('topic_id')->constrained()->cascadeOnDelete();
            $table->string('word');
            $table->string('phonetic')->nullable();
            $table->string('meaning_vi');
            $table->string('part_of_speech', 64)->nullable();
            $table->string('audio_url')->nullable();
            $table->timestamps();

            $table->index(['language_id', 'level_id', 'topic_id'], 'vocab_lang_level_topic_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vocabularies');
    }
};
