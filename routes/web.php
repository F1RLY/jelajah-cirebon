<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.public.home')->name('public.home');
Route::view('/tentang-cirebon', 'pages.public.about')->name('public.about');

Route::prefix('budaya')->name('public.cultures.')->group(function (): void {
    Route::view('/', 'pages.public.cultures.index')->name('index');
    Route::view('/{slug}', 'pages.public.cultures.show')->name('show');
});

Route::prefix('destinasi')->name('public.destinations.')->group(function (): void {
    Route::view('/', 'pages.public.destinations.index')->name('index');
    Route::view('/{slug}', 'pages.public.destinations.show')->name('show');
});

Route::view('/kuliner', 'pages.public.culinary.index')->name('public.culinary.index');

Route::prefix('berita')->name('public.articles.')->group(function (): void {
    Route::view('/', 'pages.public.articles.index')->name('index');
    Route::view('/agenda', 'pages.public.articles.agenda')->name('agenda');
    Route::view('/{slug}', 'pages.public.articles.show')->name('show');
});
