<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Editorial review: extends an article of type "review" (1:1).
        Schema::create('game_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();

            $table->decimal('score', 3, 1);                    // final score /10
            $table->decimal('graphics', 3, 1);
            $table->decimal('gameplay', 3, 1);
            $table->decimal('story', 3, 1);
            $table->decimal('sound', 3, 1);
            $table->decimal('performance', 3, 1);

            $table->json('pros')->nullable();                  // ["..."]
            $table->json('cons')->nullable();
            $table->string('platform_played', 50)->nullable();
            $table->string('verdict', 255)->nullable();        // one-line summary
            $table->timestamps();

            $table->index('game_id');
            $table->index('score');
        });

        // Reader ratings (1-10), one per user per game.
        Schema::create('game_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');             // validated 1..10
            $table->timestamps();

            $table->unique(['game_id', 'user_id']);
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_ratings');
        Schema::dropIfExists('game_reviews');
    }
};
