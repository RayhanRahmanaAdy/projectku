<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TestimonialController;


// Route::get('/', function () {
//     return view('layouts.main');
// });


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/portofolio', [PortfolioController::class, 'index'])
    ->name('portfolio');

Route::get('/portofolio/{slug}', [PortfolioController::class, 'show'])->name('portfolio.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');

Route::get('/layanan/joki-website', [LayananController::class, 'jokiWebsite'])
    ->name('layanan.joki-website');

Route::get('/layanan/desain-grafis', [LayananController::class, 'desainGrafis'])
    ->name('layanan.desain-grafis');

Route::get('/layanan/paket-bundling', [LayananController::class, 'paketBundling'])
    ->name('layanan.paket-bundling');

/* KONTAK */
Route::get('/kontak', [ContactController::class, 'index'])
    ->name('kontak');

Route::get('/testimoni', [TestimonialController::class, 'index'])
    ->name('testimoni');
