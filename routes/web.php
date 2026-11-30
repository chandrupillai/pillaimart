<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/goals', [PageController::class, 'goals'])->name('goals');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');

Route::get('/sitemap.xml', function () {

    $urls = [
        [
            'loc' => url('/'),
            'changefreq' => 'daily',
            'priority' => '1.0',
        ],
        [
            'loc' => url('/about'),
            'changefreq' => 'monthly',
            'priority' => '0.7',
        ],
        [
            'loc' => url('/contact'),
            'changefreq' => 'monthly',
            'priority' => '0.7',
        ],
        [
            'loc' => url('/products'),
            'changefreq' => 'daily',
            'priority' => '0.9',
        ],
    ];

    $xml = view('sitemap', compact('urls'))->render();

    return response($xml, 200)
        ->header('Content-Type', 'application/xml');
});