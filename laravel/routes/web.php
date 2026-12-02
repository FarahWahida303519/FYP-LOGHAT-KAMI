<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AudioController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('pages.index'));
foreach (['index', 'about', 'corpus', 'account', 'expert-login'] as $page) {
    Route::view('/'.$page.'.html', 'pages.'.$page);
}
foreach (['contribute', 'screening', 'submissions'] as $page) {
    Route::view('/'.$page.'.html', 'pages.'.$page)->middleware('auth');
}
foreach (['expert', 'expert-review', 'review'] as $page) {
    Route::view('/'.$page.'.html', 'pages.'.$page)->middleware(['auth', 'expert']);
}

Route::prefix('api')->group(function () {
    Route::get('/me', [AccountController::class, 'me']);
    Route::post('/register', [AccountController::class, 'register'])->middleware(['guest', 'throttle:6,1']);
    Route::post('/login', [AccountController::class, 'login'])->middleware(['guest', 'throttle:5,1']);
    Route::get('/geography', [EntryController::class, 'geography']);
    Route::get('/corpus', [EntryController::class, 'corpus'])->middleware('throttle:120,1');
    Route::get('/entries/{entry}', [EntryController::class, 'show'])->whereNumber('entry');
    Route::get('/audio/{audio}', [AudioController::class, 'show'])->whereNumber('audio');
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AccountController::class, 'logout']);
        Route::put('/profile', [AccountController::class, 'update']);
        Route::get('/submissions', [EntryController::class, 'mine']);
        Route::post('/entries', [EntryController::class, 'store'])->middleware('throttle:10,1');
        Route::get('/expert/entries', [ReviewController::class, 'index'])->middleware('expert');
        Route::post('/expert/entries/{entry}/review', [ReviewController::class, 'store'])->whereNumber('entry')->middleware(['expert', 'throttle:30,1']);
    });
});
