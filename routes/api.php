<?php

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('tickets/statistics', [TicketController::class, 'statistics'])
    ->middleware('throttle:2,1');
Route::post('tickets', [TicketController::class, 'store']);
