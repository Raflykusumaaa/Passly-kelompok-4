<?php

use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\JourneyController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\HotelLinkController;

Route::get('/', [EventController::class, 'home'])->name('home');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::post('/events/{event}/cart', [OrderController::class, 'cart'])->name('cart.store');
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{order}/success', [JourneyController::class, 'success'])->name('orders.success');
Route::post('/orders/{order}/hotels', [JourneyController::class, 'saveHotels'])->name('orders.hotels');
Route::get('/tickets', [TicketController::class, 'index'])->name('tickets');
Route::get('/go/hotel/{hotel}/{ota}', [HotelLinkController::class, 'go'])->name('hotel.go');
