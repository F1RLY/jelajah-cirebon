<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CulinaryController as AdminCulinaryController;
use App\Http\Controllers\Admin\CultureController as AdminCultureController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\MapsLookupController;
use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\CulinaryController;
use App\Http\Controllers\Public\CultureController;
use App\Http\Controllers\Public\DestinationController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('public.home');
Route::view('/tentang-cirebon', 'pages.public.about')->name('public.about');

Route::prefix('budaya')->name('public.cultures.')->group(function (): void {
    Route::get('/', [CultureController::class, 'index'])->name('index');
    Route::get('/{slug}', [CultureController::class, 'show'])->name('show');
});

Route::prefix('destinasi')->name('public.destinations.')->group(function (): void {
    Route::get('/', [DestinationController::class, 'index'])->name('index');
    Route::get('/{slug}', [DestinationController::class, 'show'])->name('show');
});

Route::prefix('kuliner')->name('public.culinary.')->group(function (): void {
    Route::get('/', [CulinaryController::class, 'index'])->name('index');
    Route::get('/{slug}', [CulinaryController::class, 'show'])->name('show');
});

Route::prefix('berita')->name('public.articles.')->group(function (): void {
    Route::get('/', [ArticleController::class, 'index'])->name('index');
    Route::get('/agenda', [ArticleController::class, 'agenda'])->name('agenda');
    Route::get('/agenda/{slug}', [ArticleController::class, 'showAgenda'])->name('agenda.show');
    Route::get('/{slug}', [ArticleController::class, 'show'])->name('show');
});

Route::prefix('admin')->middleware('guest')->group(function (): void {
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
});

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
        Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
        Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.update');
    });

    Route::middleware(['auth', EnsureUserIsAdmin::class])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('/maps-lookup', MapsLookupController::class)->name('maps.lookup');
        Route::resource('categories', AdminCategoryController::class)->except('show');
        Route::resource('cultures', AdminCultureController::class)->except('show');
        Route::resource('destinations', AdminDestinationController::class)->except('show');
        Route::resource('culinary', AdminCulinaryController::class)->except('show');
        Route::resource('articles', AdminArticleController::class)->except('show');
        Route::resource('events', AdminEventController::class)->except('show');
    });
});
