<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Tools\DnsLookupController;
use App\Http\Controllers\Tools\PasswordGeneratorController;
use App\Http\Controllers\Tools\SecurityHeadersController;
use App\Http\Controllers\Tools\ServerConfigController;
use App\Http\Controllers\Tools\SslCheckerController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [PageController::class, 'home'])->name('home');

// Tool #1: SSL Certificate & Expiration Checker
Route::get('/ssl-checker', [SslCheckerController::class, 'index'])->name('tools.ssl');

// Tool #2: DNS & Propagation Lookup Tool
Route::get('/dns-lookup', [DnsLookupController::class, 'index'])->name('tools.dns');

// Tool #3: HTTP Security Headers & Status Checker
Route::get('/security-headers', [SecurityHeadersController::class, 'index'])->name('tools.headers');

// Tool #4: Password Generator & Strength Analyzer (Client-Side)
Route::get('/password-generator', [PasswordGeneratorController::class, 'index'])->name('tools.password');

// Tool #5: Nginx Server Block & Cron Job Generator (Client-Side)
Route::get('/server-config-generator', [ServerConfigController::class, 'index'])->name('tools.server-config');

// Legacy /tools/* redirects
Route::prefix('tools')->name('tools.')->group(function () {
    Route::redirect('/ssl-checker', '/ssl-checker', 301);
    Route::redirect('/dns-lookup', '/dns-lookup', 301);
    Route::redirect('/security-headers', '/security-headers', 301);
    Route::redirect('/password-generator', '/password-generator', 301);
    Route::redirect('/nginx-cron-generator', '/server-config-generator', 301);
});

// Technical Guides & Cheatsheets
Route::get('/guides', [GuideController::class, 'index'])->name('guides.index');
Route::get('/guides/{slug}', [GuideController::class, 'show'])
    ->whereIn('slug', [
        'check-ssl-certificate-expiry-and-chain',
        'dns-propagation-and-record-lookup-guide',
        'essential-http-security-headers-guide',
        'linux-crontab-syntax-cheatsheet',
    ])
    ->name('guides.show');

// Compliance & Static Pages
Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::post('/contact', [ContactController::class, 'submit'])->middleware('throttle:10,1')->name('pages.contact.submit');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('pages.terms');

// Dynamic XML Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Lightweight health check for Render & UptimeRobot (no DB or session overhead)
Route::get('/health', HealthController::class)
    ->withoutMiddleware([
        \Illuminate\Cookie\Middleware\EncryptCookies::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    ])
    ->name('health');
