<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/registerr', [RegisterController::class, 'register'])->name('checkregister');
Route::get('/', [LoginController::class, 'showLogin'])->name('login');
Route::post('/loginn', [LoginController::class, 'login'])->name('checklogin');

Route::middleware(['auth'])->group(function () {

Route::middleware(['admin'])->group(function () {
    Route::resource('room', RoomController::class);
});

    Route::get('/dashboard', [BookingController::class, 'dashboardIndex'])->name('dashboard');



Route::middleware(['user'])->group(function () {
    Route::resource('booking', BookingController::class);

});

Route::resource('user', UserController::class);
Route::post('/users/{id}/approve', [UserController::class, 'approve'])->name('users.approve');
Route::post('/users/{id}/notapprove', [UserController::class, 'notapprove'])->name('users.notapprove');


Route::get('/booking/cancel/{id}', [BookingController::class, 'cancel'])->name('booking.cancel');
Route::get('/booking/user/edit/{booking}', [BookingController::class, 'editUser'])->name('booking.user.edit');
Route::put('/booking/user/{booking}', [BookingController::class, 'updateUser'])->name('booking.user');
Route::get('/bookings', [BookingController::class, 'booking'])->name('booking.booking');

Route::get('booking/{id}/edit-booking', [BookingController::class, 'editBooking'])->name('room.booking.edit');
Route::put('booking/{id}/update-booking', [BookingController::class, 'updateBooking'])->name('room.booking.update');


Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

});