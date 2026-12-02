<?php

use App\Http\Controllers\LinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LinkController::class, 'index']);

Route::post('/encurtar', [LinkController::class, 'store']);

Route::get('/{codigo}', [LinkController::class, 'redirecionar']);
