<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CvController;

// Ubah route '/' agar langsung memanggil Controller
Route::get('/', [CvController::class, 'index']);