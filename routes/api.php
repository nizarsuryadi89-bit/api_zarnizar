<?php

use App\Http\Controllers\Api\PublicReportController;
use Illuminate\Support\Facades\Route;

Route::post('/public-reports', [PublicReportController::class, 'store']);
Route::get('/public-reports/{id}', [PublicReportController::class, 'show']);
