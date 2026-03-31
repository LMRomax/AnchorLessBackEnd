<?php


use App\Http\Controllers\API\FileController;
use Illuminate\Support\Facades\Route;

Route::prefix('files')->group(function () {
    Route::get('/', [FileController::class, 'index']);
    Route::post('/', [FileController::class, 'store']);
    Route::delete('/{file}', [FileController::class, 'destroy']);
});