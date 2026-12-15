<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LlmsController;
use App\Http\Controllers\ProcessController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SeoAliasController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// }); 


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/work', 'frontend.work')->name('work');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:6,1')->name('contact.send');
Route::get('/process', [ProcessController::class, 'index'])->name('process');
Route::get('/services', [ServicesController::class, 'index'])->name('services');
Route::get('/faq', [FaqController::class, 'index'])->name('faq');
Route::get('/resume', [ResumeController::class, 'index'])->name('resume');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');


// SEO: XML sitemap + 301 redirects for "SEO Slug" aliases (the fallback only runs when no other route matches)
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/llms.txt', LlmsController::class)->name('llms');
Route::fallback(SeoAliasController::class);