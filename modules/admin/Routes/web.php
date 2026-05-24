<?php

use Illuminate\Support\Facades\Route;
use Modules\admin\Http\Controllers\RolesController;
use Modules\admin\Http\Controllers\UsersController;

Route::middleware(['web', 'auth', 'role:admin', 'permission:menu.admin.users|menu.admin.roles'])->group(function () {
    Route::get('/admin/users', [UsersController::class, 'index'])->name('lacatoni.admin.users.index');
    Route::get('/admin/users/criar', [UsersController::class, 'create'])->name('lacatoni.admin.users.create');
    Route::post('/admin/users', [UsersController::class, 'store'])->name('lacatoni.admin.users.store');
    Route::get('/admin/users/{user}/editar', [UsersController::class, 'edit'])->name('lacatoni.admin.users.edit');
    Route::put('/admin/users/{user}', [UsersController::class, 'update'])->name('lacatoni.admin.users.update');
    Route::delete('/admin/users/{user}', [UsersController::class, 'destroy'])->name('lacatoni.admin.users.destroy');

    Route::get('/admin/roles', [RolesController::class, 'index'])->name('lacatoni.admin.roles.index');
    Route::get('/admin/roles/criar', [RolesController::class, 'create'])->name('lacatoni.admin.roles.create');
    Route::post('/admin/roles', [RolesController::class, 'store'])->name('lacatoni.admin.roles.store');
    Route::get('/admin/roles/{role}/editar', [RolesController::class, 'edit'])->name('lacatoni.admin.roles.edit');
    Route::put('/admin/roles/{role}', [RolesController::class, 'update'])->name('lacatoni.admin.roles.update');
    Route::delete('/admin/roles/{role}', [RolesController::class, 'destroy'])->name('lacatoni.admin.roles.destroy');
});
