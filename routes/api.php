<?php

use App\Http\Controllers\EodController;
use Illuminate\Support\Facades\Route;

Route::prefix('eod')->group(function(){
    Route::get('/', [EodController::class, 'index']);
});