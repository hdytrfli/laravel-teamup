<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SportController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

Route::get('/', [LandingController::class, 'welcome'])->name('welcome');
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/contact', fn() => view('contact'))->name('contact');
Route::get('/services', [LandingController::class, 'services'])->name('services');
Route::get('/sports/{sport}', [ArticleController::class, 'show'])->name('articles.show');

Route::middleware('auth')->group(function () {
  Route::get('/dashboard', fn() => redirect()->route('admin.dashboard'))->name('dashboard');
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')
  ->as('admin.')
  ->prefix('admin')
  ->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', UserController::class);
    Route::resource('sports', SportController::class);
    Route::resource('sports.clubs', ClubController::class)->shallow();
    Route::resource('sports.contents', ContentController::class)->shallow();
    Route::resource('sports.comments', CommentController::class)->shallow();
  });

require __DIR__ . '/auth.php';
