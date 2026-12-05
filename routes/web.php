<?php

use App\Http\Controllers\Admin\SubsidiaryController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\SitemapController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->middleware('nocache')->name('home');
Route::get('/about', [HomeController::class, 'about'])->middleware('nocache')->name('about');
Route::get('/shares-and-investment', [HomeController::class, 'subsidiaries'])->middleware('nocache')->name('subsidiaries');
Route::get('/shares-and-investment/{slug}', [HomeController::class, 'subsidiaryDetail'])->middleware('nocache')->name('subsidiaries.show');
Route::post('/shares-and-investment/{slug}/enquire', [SubsidiaryController::class, 'enquire'])->name('subsidiaries.enquire');
Route::get('/services', [HomeController::class, 'services'])->middleware('nocache')->name('services');
Route::get('/services/{slug}', [HomeController::class, 'serviceDetail'])->middleware('nocache')->name('services.show');
Route::get('/news', [HomeController::class, 'blogs'])->middleware('nocache')->name('blogs');
Route::get('/news/{slug}', [HomeController::class, 'blogDetail'])->middleware('nocache')->name('blogs.details');
Route::get('/careers', [HomeController::class, 'careers'])->middleware('nocache')->name('careers');
Route::post('/careers/apply', [HomeController::class, 'applyCareer'])->name('careers.apply');
Route::get('/contact', [HomeController::class, 'contact'])->middleware('nocache')->name('contact');
Route::post('/contact/submit', [HomeController::class, 'submitContactForm'])->name('contact.submit');
Route::get('/language/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'ar'], true)) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->whereIn('locale', ['en', 'ar'])->name('language.switch');



Route::get('/sitemap.xml', [SitemapController::class, 'index'])
    ->name('sitemap');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
