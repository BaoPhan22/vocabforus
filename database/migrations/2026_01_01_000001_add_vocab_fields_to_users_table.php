<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('password')->nullable()->change();
            $table->string('google_id')->nullable()->unique()->after('email');
            $table->string('avatar')->nullable()->after('google_id');
            $table->boolean('is_admin')->default(false)->after('avatar');
            $table->unsignedInteger('current_streak')->default(0)->after('is_admin');
            $table->unsignedInteger('longest_streak')->default(0)->after('current_streak');
            $table->date('last_study_date')->nullable()->after('longest_streak');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'google_id',
                'avatar',
                'is_admin',
                'current_streak',
                'longest_streak',
                'last_study_date',
            ]);
            $table->string('password')->nullable(false)->change();
        });
    }
};
