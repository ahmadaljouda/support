<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/language/{locale}', function ($locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session(['locale' => $locale]);
    }

    return back();
});

Route::get('/tickets/create', function () {
    return view('tickets.create');
});

Route::post('/tickets', [TicketController::class, 'store']);

Route::get('/tickets/track', function () {
    return view('tickets.track');
});

Route::post('/tickets/track', [TicketController::class, 'track'])
    ->middleware('throttle:10,1');

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

Route::middleware('auth')->group(function () {
    Route::get('/admin/tickets', [TicketController::class, 'index']);
    Route::get('/admin/tickets/{id}', [TicketController::class, 'show']);
    Route::get('/admin/tickets/{id}/image', [TicketController::class, 'image']);
    Route::put('/admin/tickets/{id}', [TicketController::class, 'update']);
    Route::post('/admin/logout', [AuthController::class, 'logout']);
});