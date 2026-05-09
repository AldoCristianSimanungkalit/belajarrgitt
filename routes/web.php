<?php

use App\Http\Controllers\WisataController;
use App\Http\Controllers\RatingController;

Route::get('/', [WisataController::class, 'index']);
Route::get('/wisata/{id}', [WisataController::class, 'show']);
Route::post('/rating', [RatingController::class, 'store']);