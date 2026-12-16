<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;

Route::get('/', function () {
    return redirect()->route('roles.index');
});

Route::resource('roles', RoleController::class);