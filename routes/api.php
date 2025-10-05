<?php

// routes/api.php

use App\Http\Controllers\Api\UrlController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Create shortened URL
    Route::post('/urls', [UrlController::class, 'store']);
    
    // Get URL details
    Route::get('/urls/{code}', [UrlController::class, 'show']);
    
    // Get URL statistics
    Route::get('/urls/{code}/stats', [UrlController::class, 'stats']);
});



