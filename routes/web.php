<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PortfolioDetailController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostDetailController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\RobotstxtController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceDetailController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StoreInquiryController;
use App\Http\Controllers\SupportingServiceController;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// URL pendek, huruf kecil, kata dipisah tanda hubung (docs/AGENTS.md bagian 10).
Route::get('/', HomeController::class)->name('home');
Route::get('/tentang', AboutController::class)->name('about');
Route::get('/layanan', ServiceController::class)->name('services.index');
Route::get('/layanan/{service}', ServiceDetailController::class)->name('services.show');
Route::get('/layanan-pendukung', SupportingServiceController::class)->name('supporting-services.index');
Route::get('/portofolio', PortfolioController::class)->name('portfolio.index');
Route::get('/portofolio/{slug}', PortfolioDetailController::class)->name('portfolio.show');
Route::get('/artikel', PostController::class)->name('posts.index');
Route::get('/artikel/{slug}', PostDetailController::class)->name('posts.show');
Route::get('/paket', PackageController::class)->name('packages.index');
Route::get('/kontak', ContactController::class)->name('contact');
Route::get('/kebijakan-privasi', PrivacyController::class)->name('privacy');

// Batasi spam dari form Kontak (docs/AGENTS.md bagian 11). Middleware ini
// membatasi percobaan mentah; jatah inquiry tersimpan (5 per 10 menit per IP)
// dihitung di StoreInquiryController supaya salah isi tidak mengunci pengunjung.
Route::post('/kontak', StoreInquiryController::class)
    ->middleware('throttle:30,10')
    ->name('contact.store');

// Crawler tidak butuh sesi: tanpa middleware ini setiap kunjungan bot menulis
// satu baris ke tabel sessions dan menerima dua cookie.
$withoutSession = [
    EncryptCookies::class,
    AddQueuedCookiesToResponse::class,
    StartSession::class,
    ShareErrorsFromSession::class,
    PreventRequestForgery::class,
    ValidateCsrfToken::class,
];

Route::get('/sitemap.xml', SitemapController::class)
    ->withoutMiddleware($withoutSession)
    ->name('sitemap');
Route::get('/robots.txt', RobotstxtController::class)
    ->withoutMiddleware($withoutSession)
    ->name('robots');
