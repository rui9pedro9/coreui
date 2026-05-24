<?php

use Illuminate\Support\Facades\Route;
use Modules\painel\Http\Controllers\DashboardController;

Route::middleware(['web', 'auth', 'permission:menu.painel'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('lacatoni.dashboard');
});
