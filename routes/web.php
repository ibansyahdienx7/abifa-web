<?php

use App\Http\Controllers\Web\ArticleController;
use App\Http\Controllers\Web\ChatController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\FeedbackController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\SitemapController;
use App\Http\Controllers\Web\TestimonialController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', function () {
    $path = public_path('sitemap.xml');
    abort_unless(file_exists($path), 404);

    return response()->file($path, [
        'Content-Type' => 'application/xml',
    ]);
})->name('sitemap');

Route::get('/site.webmanifest', function () {
    $base = rtrim(config('app.url'), '/');

    return response()->json([
        'name' => config('app.brand'),
        'short_name' => config('app.brand'),
        'description' => 'LIMS, GxP, CSV, CQV & Training untuk industri farmasi, biopharmaceutical, food & beverages.',
        'start_url' => '/',
        'scope' => '/',
        'id' => '/',
        'display' => 'standalone',
        'orientation' => 'any',
        'theme_color' => '#2596be',
        'background_color' => '#ffffff',
        'categories' => ['business', 'productivity'],
        'icons' => [
            ['src' => "{$base}/android-chrome-192x192.png", 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => "{$base}/android-chrome-512x512.png", 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any maskable'],
        ],
    ], 200, [
        'Content-Type' => 'application/manifest+json',
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->name('manifest');
Route::get('/robots.txt', function () {
    $sitemap = url('/sitemap.xml');

    return response("User-agent: *\nAllow: /\n\nSitemap: {$sitemap}\n", 200, ['Content-Type' => 'text/plain']);
})->name('robots');

Route::get('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'id'])) {
        session(['locale' => $locale]);
        App::setLocale($locale);
    }

    return redirect()->back();
})->name('locale.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/features', [HomeController::class, 'features'])->name('features');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/services/lims', [HomeController::class, 'serviceLims'])->name('services.lims');
Route::get('/services/gxp-consultation', [HomeController::class, 'serviceGxp'])->name('services.gxp');
Route::get('/services/csv', [HomeController::class, 'serviceCsv'])->name('services.csv');
Route::get('/services/training', [HomeController::class, 'serviceTraining'])->name('services.training');
Route::get('/services/cqv-audit', [HomeController::class, 'serviceCqv'])->name('services.cqv');
Route::get('/services/pharmaceutical', [HomeController::class, 'servicePharmaceutical'])->name('services.pharmaceutical');
Route::get('/services/biopharmaceutical', [HomeController::class, 'serviceBiopharmaceutical'])->name('services.biopharmaceutical');
Route::get('/services/food-beverages', [HomeController::class, 'serviceFoodBeverages'])->name('services.food_beverages');
Route::get('/pricing', [HomeController::class, 'pricing'])->name('pricing');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles');
Route::get('/articles/insight/{slug}', [ArticleController::class, 'insight'])->name('articles.insight');
Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback');
Route::post('/feedback', [FeedbackController::class, 'submit'])->name('feedback.submit');
Route::post('/testimonial', [TestimonialController::class, 'store'])->name('testimonial.submit');
Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');
Route::post('/chat/clear', [ChatController::class, 'clear'])->name('chat.clear');
Route::get('/chat/history', [ChatController::class, 'history'])->name('chat.history');
Route::get('/legal', [HomeController::class, 'legal'])->name('legal');
Route::get('/privacy-policy', [HomeController::class, 'privacyPolicy'])->name('privacy');
Route::get('/cookie', [HomeController::class, 'cookie'])->name('cookie');
Route::get('/terms-of-use', [HomeController::class, 'termsOfUse'])->name('terms');

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
