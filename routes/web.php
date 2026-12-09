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

/*
| TEMPORARY placeholders so the navigation never 404s.
| Each is replaced by a real controller in Phase 3/4; delete this loop then.
*/
foreach ([
    'reviews' => 'Reviews',
    'news' => 'Gaming News',
    'community' => 'Community',
    'polls' => 'Polls',
    'about' => 'About Us',
    'contact' => 'Contact Us',
    'search' => 'Search',
    'privacy' => 'Privacy Policy',
    'terms' => 'Terms of Service',
] as $uri => $title) {
    Route::view('/'.$uri, 'soon', ['title' => $title])->name($uri);
}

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
