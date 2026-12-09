<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete(); // author
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('game_id')->nullable()->constrained()->nullOnDelete();

            $table->string('type', 20)->default('article');   // article | news | review
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('content');                       // sanitized HTML
            $table->string('cover_image')->nullable();
            $table->string('cover_caption')->nullable();

            $table->string('status', 20)->default('draft');    // draft | published
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_editors_pick')->default(false);
            $table->unsignedSmallInteger('reading_time')->default(1); // minutes

            // Denormalised counters (avoid COUNT(*) per card render)
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedInteger('likes_count')->default(0);
            $table->unsignedInteger('comments_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
            $table->index(['type', 'status', 'published_at']);
            $table->index(['is_featured', 'status']);
            $table->index(['is_editors_pick', 'status']);
            $table->index('views_count');
            $table->fullText(['title', 'subtitle', 'excerpt', 'content']);
        });

        Schema::create('article_tag', function (Blueprint $table) {
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->primary(['article_id', 'tag_id']);
            $table->index('tag_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('article_tag');
        Schema::dropIfExists('articles');
    }
};
