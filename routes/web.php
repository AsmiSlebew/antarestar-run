<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function () {
    Route::get('/events', [App\Http\Controllers\Admin\EventAdminController::class, 'index']);
});
Route::get('/admin/events/{event}/participants', [App\Http\Controllers\Admin\EventAdminController::class, 'participants']);
Route::get('/admin/events/{event}/participants/export', [App\Http\Controllers\Admin\EventAdminController::class, 'exportParticipants']);
Route::get('/admin/events/{event}/edit', [App\Http\Controllers\Admin\EventAdminController::class, 'edit']);
Route::post('/admin/events/{event}/update', [App\Http\Controllers\Admin\EventAdminController::class, 'update']);

Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{event}', [EventController::class, 'show']);
Route::post('/events/{event}/register', [EventController::class, 'register']);
Route::get('/events/{event}/participants', [EventController::class, 'participants']);
Route::get('/events/{event}/participants/export', [EventController::class, 'exportParticipants']);



