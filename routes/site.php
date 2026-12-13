<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\DiscussionController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

// ---- Static pages ----------------------------------------------------------
Route::view('/about', 'pages.about')->name('about');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');

// ---- Listings --------------------------------------------------------------
Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews');
Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/search', [SearchController::class, 'index'])->name('search');

// ---- Contact ---------------------------------------------------------------
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

// ---- Polls -----------------------------------------------------------------
Route::get('/polls', [\App\Http\Controllers\OpinionController::class, 'index'])->name('polls');

// ---- Community -------------------------------------------------------------
Route::get('/community', [DiscussionController::class, 'index'])->name('community');

Route::middleware('auth')->group(function () {
    Route::post('/polls/{poll}/vote', [PollController::class, 'vote'])->middleware('throttle:30,1')->name('polls.vote');

    // «new» باید قبل از {slug} بیاید
    Route::get('/community/new', [DiscussionController::class, 'create'])->name('community.create');
    Route::post('/community', [DiscussionController::class, 'store'])->middleware('throttle:5,1')->name('community.store');
    Route::post('/community/{slug}/reply', [DiscussionController::class, 'reply'])->middleware('throttle:10,1')->name('community.reply');
    Route::post('/community/{slug}/like', [DiscussionController::class, 'like'])->middleware('throttle:60,1')->name('community.like');
    Route::delete('/community/replies/{reply}', [DiscussionController::class, 'destroyReply'])->name('community.replies.destroy');
    Route::delete('/community/{discussion}', [DiscussionController::class, 'destroy'])->name('community.destroy');
});

Route::get('/community/{slug}', [DiscussionController::class, 'show'])->name('community.show');

// ---- پیام‌های من --------------------------------------------------------------
Route::get('/contact/mine', [ContactController::class, 'mine'])->middleware('auth')->name('contact.mine');

// ---- نقد کاربران -----------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::post('/reviews/user', [ReviewController::class, 'storeUser'])->middleware('throttle:5,1')->name('reviews.user.store');
    Route::delete('/reviews/user/{userReview}', [ReviewController::class, 'destroyUser'])->name('reviews.user.destroy');
});
