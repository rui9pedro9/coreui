<?php

use Illuminate\Support\Facades\Route;
use Modules\producao\Http\Controllers\ProducaoController;

Route::middleware(['web', 'auth', 'permission:menu.producao'])->group(function () {
    Route::get('/producao', [ProducaoController::class, 'index'])->name('lacatoni.producao.index');
    Route::get('/producao/criar', [ProducaoController::class, 'create'])->name('lacatoni.producao.create');
    Route::get('/producao/{producao}/editar', [ProducaoController::class, 'edit'])->name('lacatoni.producao.edit');
    Route::post('/producao', [ProducaoController::class, 'store'])->name('lacatoni.producao.store');
    Route::put('/producao/{producao}', [ProducaoController::class, 'update'])->name('lacatoni.producao.update');
    Route::delete('/producao/{producao}', [ProducaoController::class, 'destroy'])->name('lacatoni.producao.destroy');
});
