<?php

use App\Http\Controllers\PetController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PetController::class, 'index'])->name('pets.index');
Route::get('/crear', [PetController::class, 'create'])->name('pets.create');
route::post('/', [PetController::class, 'store'])->name('pets.store');
