<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EquipmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('equipments.index'));

Route::resource('equipments', EquipmentController::class)->except(['show']);
Route::resource('categories', CategoryController::class)->only(['index', 'destroy']);