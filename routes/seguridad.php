<?php

use App\Http\Controllers\Seguridad\PermisosController;
use App\Http\Controllers\Seguridad\RolesController;
use Illuminate\Support\Facades\Route;

Route::resource('roles',RolesController::class);

//permisos
Route::resource('permisos',PermisosController::class);