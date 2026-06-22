<?php

use App\Http\Controllers\Api\PendakiSearchController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/pendaki/search', [PendakiSearchController::class, 'search']);
});
