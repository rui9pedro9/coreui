<?php

use Illuminate\Support\Facades\Route;
use Modules\entregas\Http\Controllers\EntregaController;

Route::middleware(['web', 'auth', 'permission:menu.entregas'])->group(function () {
    Route::get('/entregas', [EntregaController::class, 'index'])->name('lacatoni.entregas.index');
    Route::get('/entregas/criar', [EntregaController::class, 'create'])->name('lacatoni.entregas.create');
    Route::get('/entregas/{entrega}/editar', [EntregaController::class, 'edit'])->name('lacatoni.entregas.edit');
    Route::post('/entregas', [EntregaController::class, 'store'])->name('lacatoni.entregas.store');
    Route::put('/entregas/{entrega}', [EntregaController::class, 'update'])->name('lacatoni.entregas.update');
    Route::delete('/entregas/{entrega}', [EntregaController::class, 'destroy'])->name('lacatoni.entregas.destroy');
});
