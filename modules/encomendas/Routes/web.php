<?php

use Illuminate\Support\Facades\Route;
use Modules\encomendas\Http\Controllers\EncomendaController;

Route::middleware(['web', 'auth', 'permission:menu.encomendas'])->group(function () {
    Route::get('/encomendas', [EncomendaController::class, 'index'])->name('lacatoni.encomendas.index');
    Route::get('/encomendas/criar', [EncomendaController::class, 'create'])->name('lacatoni.encomendas.create');
    Route::get('/encomendas/{encomenda}/editar', [EncomendaController::class, 'edit'])->name('lacatoni.encomendas.edit');
    Route::post('/encomendas', [EncomendaController::class, 'store'])->name('lacatoni.encomendas.store');
    Route::put('/encomendas/{encomenda}', [EncomendaController::class, 'update'])->name('lacatoni.encomendas.update');
    Route::delete('/encomendas/{encomenda}', [EncomendaController::class, 'destroy'])->name('lacatoni.encomendas.destroy');
    Route::get('/encomendas/{encomenda}/estado', [EncomendaController::class, 'estado'])->name('lacatoni.encomendas.estado');
    Route::post('/encomendas/{encomenda}/estado', [EncomendaController::class, 'storeEstado'])->name('lacatoni.encomendas.estado.store');
    Route::post('/encomendas/{encomenda}/anexos', [EncomendaController::class, 'addAnexo'])->name('lacatoni.encomendas.anexos.store');
    Route::delete('/encomendas/{encomenda}/anexos/{anexo}', [EncomendaController::class, 'deleteAnexo'])->name('lacatoni.encomendas.anexos.destroy');
});
