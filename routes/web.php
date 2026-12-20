<?php

use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/'.config('penyu.default_locale', 'en')));
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::prefix('{locale}')->where(['locale' => 'en|id'])->group(function (): void {
    Route::get('/', [PageController::class, 'home'])->name('home');
    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/articles', [PageController::class, 'articles'])->name('articles.index');
    Route::get('/articles/{slug}', [PageController::class, 'article'])->name('articles.show');
    Route::get('/donation', [PageController::class, 'donation'])->name('donation');
    Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
    Route::get('/experiences', [ExperienceController::class, 'index'])->name('experiences.index');
    Route::get('/experiences/{experience}', [ExperienceController::class, 'show'])->name('experiences.show');
    Route::get('/visitor-guide', [PageController::class, 'guide'])->name('guide');
    Route::get('/plan-a-visit', [InquiryController::class, 'create'])->name('inquiries.create');
    Route::post('/inquiries', [InquiryController::class, 'store'])->middleware('throttle:inquiries')->name('inquiries.store');
    Route::get('/inquiries/receipt', [InquiryController::class, 'receipt'])->name('inquiries.receipt');
    Route::get('/contact', [PageController::class, 'contact'])->name('contact');
    Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
    Route::get('/terms', [PageController::class, 'terms'])->name('terms');
});
