<?php

use App\Http\Controllers\Api\SearchHistoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/search-histories', [SearchHistoryController::class, 'index']);
Route::post('/search-histories', [SearchHistoryController::class, 'store']);
Route::put('/search-histories/{id}', [SearchHistoryController::class, 'update']);
Route::delete('/search-histories/{id}', [SearchHistoryController::class, 'destroy']);
