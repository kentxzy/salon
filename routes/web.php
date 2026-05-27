<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
      return view('welcome');
});

// Tanan diri required ni sha sa user pag mag logged in sila

Route::middleware(['auth', 'verified'])->group(function () {
      Route::get('/dashboard', function () {
              return view('dashboard');
      })->name('dashboard');

      Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
      Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
      Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

// diri na ih add ang salon routes tas ang routes must be plural!!

      Route::resource('services', ServiceController::class);
      Route::resource('appointments', AppointmentController::class);
      Route::resource('payments', PaymentController::class);
});

require __DIR__. '/auth.php';
