<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [WebAuthController::class,'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class,'login'])->name('login.post');
Route::get('/register', [WebAuthController::class,'showRegister'])->name('register');
Route::post('/register', [WebAuthController::class,'register'])->name('register.post');
Route::post('/logout', [WebAuthController::class,'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/minha-conta', [HomeController::class,'clientDashboard'])->middleware('role:CLIENTE')->name('client.dashboard');
    Route::get('/funcionario', [HomeController::class,'employeeDashboard'])->middleware('role:FUNCIONARIO')->name('employee.dashboard');
    Route::get('/admin', [HomeController::class,'adminDashboard'])->middleware('role:ADMIN')->name('admin.dashboard');
    
    // Serviços (admin)
    Route::get('/services', [App\Http\Controllers\ServiceController::class,'index'])->name('services.index');
    Route::middleware('role:ADMIN')->group(function () {
        Route::get('/services/create', [App\Http\Controllers\ServiceController::class,'create'])->name('services.create');
        Route::post('/services', [App\Http\Controllers\ServiceController::class,'store'])->name('services.store');
        Route::get('/services/{service}/edit', [App\Http\Controllers\ServiceController::class,'edit'])->name('services.edit');
        Route::put('/services/{service}', [App\Http\Controllers\ServiceController::class,'update'])->name('services.update');
        Route::delete('/services/{service}', [App\Http\Controllers\ServiceController::class,'destroy'])->name('services.destroy');
    });

    // Agendamentos
    Route::get('/appointments', [App\Http\Controllers\AppointmentController::class,'index'])->name('appointments.index');
    Route::get('/appointments/create', [App\Http\Controllers\AppointmentController::class,'create'])->name('appointments.create');
    Route::post('/appointments', [App\Http\Controllers\AppointmentController::class,'store'])->name('appointments.store');
    Route::post('/appointments/{id}/cancel', [App\Http\Controllers\AppointmentController::class,'cancel'])->name('appointments.cancel');

    // Pagamentos
    Route::get('/payments', [App\Http\Controllers\PaymentController::class,'index'])->name('payments.index');
});
