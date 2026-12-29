<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ArticleRequestController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/'.config('penyu.default_locale', 'en')));
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PageController::class, 'robots'])->name('robots');
Route::get('/article-images/{article}/{file}', [ArticleController::class, 'photo'])->whereNumber('article')->where('file', '[a-f0-9-]+\.(jpg|png|webp)')->name('article.photo');
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest:admin')->group(function (): void {
        Route::get('/login', [AuthController::class, 'create'])->name('login');
        Route::post('/login', [AuthController::class, 'store'])->name('login.store');
    });
    Route::middleware('auth:admin')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', [ArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
        Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
        Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
        Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update');
        Route::get('/articles/{article}/preview/{locale}', [ArticleController::class, 'preview'])->where('locale', 'en|id')->name('articles.preview');
        Route::get('/articles/{article}/delete', [ArticleController::class, 'confirm'])->name('articles.delete');
        Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
        Route::post('/articles/{article}/restore', [ArticleController::class, 'restore'])->whereNumber('article')->name('articles.restore');
        Route::get('/article-requests/{articleRequest}', [ArticleRequestController::class, 'show'])->whereUuid('articleRequest')->name('article-requests.show');
        Route::middleware('throttle:10,1')->group(function (): void {
            Route::post('/article-requests', [ArticleRequestController::class, 'store'])->name('article-requests.store');
            Route::post('/article-requests/{articleRequest}/retry', [ArticleRequestController::class, 'retry'])->whereUuid('articleRequest')->name('article-requests.retry');
        });
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    });
});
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
