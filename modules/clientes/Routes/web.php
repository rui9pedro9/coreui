<?php

use Illuminate\Support\Facades\Route;
use Modules\clientes\Http\Controllers\ClienteController;

Route::middleware(['web', 'auth', 'permission:menu.clientes'])->group(function () {
    Route::get('/clientes', [ClienteController::class, 'index'])->name('lacatoni.clientes.index');
    Route::get('/clientes/criar', [ClienteController::class, 'create'])->name('lacatoni.clientes.create');
    Route::get('/clientes/{cliente}/editar', [ClienteController::class, 'edit'])->name('lacatoni.clientes.edit');
    Route::post('/clientes', [ClienteController::class, 'store'])->name('lacatoni.clientes.store');
    Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('lacatoni.clientes.update');
    Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])->name('lacatoni.clientes.destroy');
});
