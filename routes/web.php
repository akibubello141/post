<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\homeController::class, 'index']);
Route::get('/create', [App\Http\Controllers\homeController::class, 'create']);
Route::post('/store', [App\Http\Controllers\homeController::class, 'store']);

Route::get('/edit/{id}', [App\Http\Controllers\homeController::class, 'edit']);
Route::post('/delete/{id}', [App\Http\Controllers\homeController::class, 'delete']);
Route::post('/update/{id}', [App\Http\Controllers\homeController::class, 'update']);