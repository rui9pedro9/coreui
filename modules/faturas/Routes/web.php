<?php

use Illuminate\Support\Facades\Route;
use Modules\faturas\Http\Controllers\FaturaController;

Route::middleware(['web', 'auth', 'permission:menu.faturas'])->group(function () {
    Route::get('/faturas', [FaturaController::class, 'index'])->name('lacatoni.faturas.index');
    Route::get('/faturas/criar', [FaturaController::class, 'create'])->name('lacatoni.faturas.create');
    Route::get('/faturas/{fatura}/editar', [FaturaController::class, 'edit'])->name('lacatoni.faturas.edit');
    Route::post('/faturas', [FaturaController::class, 'store'])->name('lacatoni.faturas.store');
    Route::put('/faturas/{fatura}', [FaturaController::class, 'update'])->name('lacatoni.faturas.update');
    Route::delete('/faturas/{fatura}', [FaturaController::class, 'destroy'])->name('lacatoni.faturas.destroy');
});
