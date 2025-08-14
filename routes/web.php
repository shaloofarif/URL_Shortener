<?php

use App\Http\Controllers\ShortUrlController;
use App\Models\Url;
use Illuminate\Support\Facades\Route;

// Bind {url} to Url model by 'code' column
Route::bind('url', function ($value) {
    return Url::where('code', $value)->firstOrFail();
});

// UI
Route::get('/',               [ShortUrlController::class, 'index'])->name('shortener.index');
Route::post('/shorten',       [ShortUrlController::class, 'store'])
     ->middleware('throttle:10,1') // limit to 10 creates per minute per IP
     ->name('shortener.store');

Route::get('/link/{url}',     [ShortUrlController::class, 'show'])->name('shortener.show'); // detail page
Route::get('/stats/{url}',    [ShortUrlController::class, 'stats'])->name('shortener.stats'); // json

// The actual short code redirect should be last so it doesn't shadow other routes
Route::get('/{url}',          [ShortUrlController::class, 'go'])->name('shortener.go');
