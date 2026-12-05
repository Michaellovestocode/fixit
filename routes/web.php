<?php

use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/services', [PageController::class, 'services'])->name('services.index');
Route::get('/projects', [PageController::class, 'projects'])->name('projects.index');
Route::get('/services/{slug}', [PageController::class, 'service'])
    ->where('slug', '[a-z0-9-]+')
    ->name('services.show');

// Contact and quote form (JSON). CSRF is skipped for this path in bootstrap/app.php.
Route::post('/contact', [EnquiryController::class, 'store'])
    ->middleware('throttle:enquiries')
    ->name('contact.store');

Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PageController::class, 'robots'])->name('robots');