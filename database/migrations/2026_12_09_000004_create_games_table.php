<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('developer')->nullable();
            $table->string('publisher')->nullable();
            $table->date('release_date')->nullable();
            $table->json('platforms')->nullable();   // ["PC","PS5","Xbox Series"]
            $table->json('genres')->nullable();      // ["Soulslike","Action RPG"]
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->boolean('is_popular')->default(false);
            $table->timestamps();

            $table->index('is_popular');
            $table->fullText('title');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
