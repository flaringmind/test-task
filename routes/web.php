<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\TicketController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/feedback-widget', 'widgets.feedback-form');

Route::group(['prefix' => '/admin'], function () {
    Route::get('/tickets', [TicketController::class, 'index']);
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])
    ->name('admin.tickets.show');
});
