<?php

use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\ProspectoController;
use Illuminate\Support\Facades\Route;

Route::prefix('catalogos')->group(function () {
    Route::get('estados', [CatalogController::class, 'estados']);
    Route::get('ciudades', [CatalogController::class, 'ciudades']);
    Route::get('plazos', [CatalogController::class, 'plazos']);
    Route::get('equipos', [CatalogController::class, 'equipos']);
});

Route::get('prospectos/check/nombre', [ProspectoController::class, 'checkNombre']);
Route::apiResource('prospectos', ProspectoController::class);
