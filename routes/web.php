<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketsWebController;




Route::get('/', [TicketsWebController::class, 'index'])->name('tickets.index');

Route::get('/vista_Tickets', [TicketsWebController::class, 'index'])->name('tickets.index');
Route::post('/nuevo_tickets', [TicketsWebController::class, 'store']);
Route::get('/vista_actualizar_tickets/{id}', [TicketsWebController::class, 'show']);
Route::post('/actualizar_tickets', [TicketsWebController::class, 'update']);
Route::post('/eliminar_tickets/{id}', [TicketsWebController::class, 'destroy']);
