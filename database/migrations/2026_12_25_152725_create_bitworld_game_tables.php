
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Profil dan progres pemain
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('username', 40)->unique();
            $table->string('avatar')->default('default');
            $table->unsignedInteger('level')->default(1);
            $table->unsignedInteger('xp')->default(0);
            $table->unsignedInteger('coins')->default(100);
            $table->timestamps();
        });

        // Enam area pembelajaran
        Schema::create('areas', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('icon', 20)->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('unlock_level')->default(1);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Materi pembelajaran
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        // Soal kuis
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained()->cascadeOnDelete();
            $table->string('type', 30);
            $table->text('question');
            $table->json('answer_key');
            $table->text('explanation')->nullable();
            $table->unsignedInteger('difficulty')->default(1);
            $table->unsignedInteger('points')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Opsi jawaban soal
        Schema::create('question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->string('option_key', 20);
            $table->text('option_text');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['question_id', 'option_key']);
        });

        // Riwayat jawaban pemain
        Schema::create('player_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->json('submitted_answer');
            $table->boolean('is_correct');
            $table->unsignedInteger('xp_awarded')->default(0);
            $table->timestamp('answered_at');
            $table->timestamps();
        });

        // Daftar quest
        Schema::create('quests', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('quest_type', 30)->default('daily');
            $table->unsignedInteger('xp_reward')->default(0);
            $table->unsignedInteger('coin_reward')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Quest milik pemain
        Schema::create('player_quests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->foreignId('quest_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('progress')->default(0);
            $table->boolean('is_claimed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['player_id', 'quest_id']);
        });

        // Daftar achievement
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('icon', 50)->nullable();
            $table->unsignedInteger('xp_reward')->default(0);
            $table->unsignedInteger('coin_reward')->default(0);
            $table->timestamps();
        });

        // Achievement pemain
        Schema::create('player_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->foreignId('achievement_id')->constrained()->cascadeOnDelete();
            $table->timestamp('unlocked_at');
            $table->timestamps();

            $table->unique(['player_id', 'achievement_id']);
        });

        // Riwayat transaksi koin dan hadiah
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->string('type', 30);
            $table->integer('amount');
            $table->string('description');
            $table->string('reference')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('player_achievements');
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('player_quests');
        Schema::dropIfExists('quests');
        Schema::dropIfExists('player_answers');
        Schema::dropIfExists('question_options');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('materials');
        Schema::dropIfExists('areas');
        Schema::dropIfExists('players');
    }
};
