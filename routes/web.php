<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoctorsController;
use App\Http\Controllers\SchedulesController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // dash
    Route::get('dashboard', [DoctorsController::class, 'index'])->name('dashboard');
    Route::get('create', [DoctorsController::class, 'create'])->name('create');
    Route::post('dashboard/create', [DoctorsController::class, 'store'])->name('dashboard.store');
    Route::delete('dashboard/{id}', [DoctorsController::class, 'destroy'])->name('dashboard.destroy');
    Route::get('dashboard/{id}/edit', [DoctorsController::class, 'edit'])->name('dashboard.edit');
    Route::put('edit/{id}', [DoctorsController::class, 'update'])->name('dashboard.update');


    //schedules
    Route::get('schedulesCreate/create', [SchedulesController::class, 'create'])->name('schedules.create');
    Route::get('schedulesCreate', [SchedulesController::class, 'index'])->name('schedulesDoctors');
    Route::post('schedules', [SchedulesController::class, 'store'])->name('schedule.store');
});

require __DIR__.'/auth.php';
