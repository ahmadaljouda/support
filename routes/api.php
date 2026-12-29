<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiTicketController;

Route::post('/tickets', [ApiTicketController::class, 'store'])
    ->middleware('throttle:10,1');

Route::post('/tickets/track', [ApiTicketController::class, 'track'])
    ->middleware('throttle:10,1');