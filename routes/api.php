<?php

use App\Http\Controllers\api\ContactController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::apiResource('contacts', ContactController::class);
});