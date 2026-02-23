<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AizdevumsController;

Route::get('/', [AizdevumsController::class, 'index']);
Route::get('/aizdevumi/{aizdevums}', [AizdevumsController::class, 'show'])->name('aizdevumi.show');
Route::post('/aizdevumi', [AizdevumsController::class, 'store']);
Route::post('/aizdevumi/{aizdevums}/atgadinat', [AizdevumsController::class, 'sutitAtgadinajumu']);
Route::delete('/aizdevumi/{aizdevums}', [AizdevumsController::class, 'destroy'])->name('aizdevumi.destroy');