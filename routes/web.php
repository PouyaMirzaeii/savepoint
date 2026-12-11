<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get("/", App\Http\Controllers\HomeController::class)->name("home");

// Language switch (fa | en), remembered in the session
Route::get('/locale/{locale}', function (string $locale) {
    abort_unless(in_array($locale, config('savepoint.locales'), true), 404);
    session(['locale' => $locale]);

    return redirect()->back();
})->name('locale');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/games', [\App\Http\Controllers\GameController::class, 'index'])->name('games');

Route::get('/articles', [\App\Http\Controllers\ArticleController::class, 'index'])->name('articles');
Route::get('/articles/{slug}', [\App\Http\Controllers\ArticleController::class, 'show'])->name('articles.show');
Route::get('/category/{category:slug}', fn (\App\Models\Category $category) => redirect()->route('articles', ['category' => $category->slug]))->name('category');

Route::middleware(['auth', 'verified', \App\Http\Middleware\EnsureStaff::class])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::redirect('/', '/admin/articles');
        Route::resource('articles', \App\Http\Controllers\Admin\ArticleController::class)->except('show');
        Route::resource('polls', \App\Http\Controllers\Admin\PollController::class)->except('show');
        Route::patch('polls/{poll}/toggle', [\App\Http\Controllers\Admin\PollController::class, 'toggle'])->name('polls.toggle');
    });

Route::middleware('auth')->group(function () {
    Route::post('/articles/{slug}/like', [\App\Http\Controllers\ArticleInteractionController::class, 'like'])
        ->middleware('throttle:60,1')->name('articles.like');
    Route::post('/articles/{slug}/bookmark', [\App\Http\Controllers\ArticleInteractionController::class, 'bookmark'])
        ->middleware('throttle:60,1')->name('articles.bookmark');
    Route::post('/articles/{slug}/comments', [\App\Http\Controllers\CommentController::class, 'store'])
        ->middleware('throttle:10,1')->name('articles.comments.store');
    Route::delete('/comments/{comment}', [\App\Http\Controllers\CommentController::class, 'destroy'])
        ->name('comments.destroy');
});

require __DIR__.'/site.php';
