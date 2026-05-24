<?php

use Illuminate\Support\Facades\Route;
use Modules\estado\Http\Controllers\EstadoController;

Route::middleware(['web', 'auth', 'permission:menu.estado'])->group(function () {
    Route::get('/estado-encomenda', [EstadoController::class, 'index'])->name('lacatoni.estado');
});
