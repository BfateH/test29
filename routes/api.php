<?php

use App\Http\Controllers\Api\CarBrandController;
use App\Http\Controllers\Api\CarController;
use App\Http\Controllers\Api\CarModelController;
use Illuminate\Support\Facades\Route;

Route::get('/carBrands', [CarBrandController::class, 'index'])->name('carBrands.index');
Route::get('/carModels', [CarModelController::class, 'index'])->name('carModels.index');

Route::prefix('cars')->group(function () {
    Route::get('/', [CarController::class, 'index'])->name('cars.index');
    Route::get('/{car_id}', [CarController::class, 'show'])->name('cars.show');
    Route::post('/', [CarController::class, 'store'])->name('cars.store');
    Route::patch('/{car}', [CarController::class, 'update'])->name('cars.update');
    Route::delete('/{car_id}', [CarController::class, 'destroy'])->name('cars.destroy');
});
