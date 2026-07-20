<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\CommentController;

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/artikel/{article}', [PublicController::class, 'show'])->name('article.show');
Route::post('/artikel/{article}/komentar', [CommentController::class, 'store'])->name('comments.store');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [ArticleController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/photo-bio', [ProfileController::class, 'updatePhotoBio'])->name('profile.photo-bio');

    Route::resource('articles', ArticleController::class)->except(['index']);
    Route::resource('categories', CategoryController::class);
});

require __DIR__.'/auth.php';