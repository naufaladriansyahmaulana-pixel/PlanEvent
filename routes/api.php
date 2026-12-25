<?php

use App\Http\Controllers\Api\MobileApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Mobile PlanEvent API Routes
|--------------------------------------------------------------------------
|
| These routes power the React Native Expo Go Mobile Application.
|
*/

// Public Endpoints
Route::get('/events', [MobileApiController::class, 'events']);
Route::get('/events/{id}', [MobileApiController::class, 'eventDetail']);
Route::get('/categories', [MobileApiController::class, 'categories']);

// Authentication Endpoints
Route::post('/auth/login', [MobileApiController::class, 'login']);
Route::post('/auth/register', [MobileApiController::class, 'register']);

// Participant Features
Route::get('/tickets/my', [MobileApiController::class, 'myTickets']);
Route::get('/tickets/my-tickets', [MobileApiController::class, 'myTickets']);

// AI Assistant
Route::post('/ai/chat', [MobileApiController::class, 'aiChat']);

// Organizer Features
Route::get('/organizer/stats', [MobileApiController::class, 'organizerStats']);
Route::post('/organizer/checkin', [MobileApiController::class, 'organizerCheckin']);
