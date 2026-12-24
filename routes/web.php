<?php

use App\Http\Controllers\AskController;
use App\Http\Controllers\BuildUpdateController;
use App\Http\Controllers\ContactEnquiryController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\SitemapController;
use App\Services\WhatsAppLinkBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', PortfolioController::class)->name('home');
Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/resume', [ResumeController::class, 'show'])->name('resume');
Route::get('/cv/download', [ResumeController::class, 'download'])->name('cv.download');
Route::get('/blog', [PostController::class, 'index'])->name('blog.index');
Route::get('/blog/feed.xml', [PostController::class, 'feed'])->name('blog.feed');
Route::get('/blog/{post:slug}', [PostController::class, 'show'])->name('blog.show');
Route::get('/products', ProductController::class)->name('products.index');
Route::get('/building', BuildUpdateController::class)->name('building.index');
Route::get('/ask', [AskController::class, 'index'])->name('ask.index');
Route::post('/api/ask', [AskController::class, 'query'])
    ->middleware('throttle:20,1')
    ->name('ask.query');
Route::view('/privacy', 'privacy')->name('privacy');
Route::get('/whatsapp', function (Request $request, WhatsAppLinkBuilder $whatsApp) {
    $text = $request->query('text');
    $url = $whatsApp->forGreeting(is_string($text) ? $text : null);

    abort_if($url === null, 404, 'WhatsApp contact is not configured.');

    return redirect()->away($url);
})->name('whatsapp');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::post('/contact', ContactEnquiryController::class)
    ->middleware('throttle:5,1')
    ->name('contact.store');
