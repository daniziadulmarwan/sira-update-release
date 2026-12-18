<?php

use App\Http\Controllers\CetakController;
use Illuminate\Support\Facades\Route;

Route::get('cetak-status', [CetakController::class, 'status']);
