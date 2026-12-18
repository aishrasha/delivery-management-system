<?php

use App\Http\Controllers\DeliveryManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DeliveryManagementController::class, 'index'])->name('dashboard');
