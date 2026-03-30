<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/health', function () {
    return response()->json([
        'status'  => 'ok',
        'service' => 'Laravel Product API',
        'version' => '1.0.0',
        'time'    => now()->toIso8601String(),
    ]);
})->name('health');

/*
|--------------------------------------------------------------------------
| Product Resource Routes
|--------------------------------------------------------------------------
*/
Route::apiResource('products', ProductController::class);
