<?php

use App\Http\Controllers\HaloUpdateController;
use App\Http\Controllers\InfoRdmController;
use App\Http\Controllers\UpdateController;
use App\Http\Controllers\LeggerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UpdateController::class, 'index']);
Route::get('/halo-update', [HaloUpdateController::class, 'index']);
Route::get('/info-rdm', [InfoRdmController::class, 'status']);
Route::get('/update/check', [UpdateController::class, 'check']);
Route::post('/update/install', [UpdateController::class, 'install']);
Route::get('/legger', [LeggerController::class, 'status']);
