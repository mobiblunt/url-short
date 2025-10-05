<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\UrlController;


// Redirect short URL to original
Route::get('/s/{code}', [UrlController::class, 'redirect'])->name('url.redirect');


