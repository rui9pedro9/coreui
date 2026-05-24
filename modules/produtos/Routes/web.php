<?php

use Illuminate\Support\Facades\Route;
use Modules\produtos\Http\Controllers\ProdutoController;

Route::middleware(['web', 'auth', 'permission:menu.produtos'])->group(function () {
    Route::get('/produtos', [ProdutoController::class, 'index'])->name('lacatoni.produtos.index');
    Route::get('/produtos/criar', [ProdutoController::class, 'create'])->name('lacatoni.produtos.create');
    Route::get('/produtos/{produto}/editar', [ProdutoController::class, 'edit'])->name('lacatoni.produtos.edit');
    Route::post('/produtos', [ProdutoController::class, 'store'])->name('lacatoni.produtos.store');
    Route::put('/produtos/{produto}', [ProdutoController::class, 'update'])->name('lacatoni.produtos.update');
    Route::delete('/produtos/{produto}', [ProdutoController::class, 'destroy'])->name('lacatoni.produtos.destroy');
});
