<?php

use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\FeedbackController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\SitemapController;
use App\Http\Controllers\Web\TestimonialController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', function () {
    $sitemap = url('/sitemap.xml');
    return response("User-agent: *\nDisallow:\n\nSitemap: {$sitemap}\n", 200, ['Content-Type' => 'text/plain']);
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
Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback');
Route::post('/feedback', [FeedbackController::class, 'submit'])->name('feedback.submit');
Route::post('/testimonial', [TestimonialController::class, 'store'])->name('testimonial.submit');
Route::get('/legal', [HomeController::class, 'legal'])->name('legal');
Route::get('/privacy-policy', [HomeController::class, 'privacyPolicy'])->name('privacy');
Route::get('/cookie', [HomeController::class, 'cookie'])->name('cookie');
Route::get('/terms-of-use', [HomeController::class, 'termsOfUse'])->name('terms');

Route::middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
