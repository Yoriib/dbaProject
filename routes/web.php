<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\MaintenanceTypeController;

// Route names are the contract with the views. If a controller isn't built yet, comment out its line:
// the navbar hides links whose route doesn't exist.

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('vehicles', VehicleController::class)->except('show');
Route::resource('drivers', DriverController::class)->except('show');

Route::resource('assignments', AssignmentController::class)->except('show');
Route::put('assignments/{assignment}/start', [AssignmentController::class, 'start'])->name('assignments.start');               // CALL sp_start_assignment
Route::put('assignments/{assignment}/complete', [AssignmentController::class, 'complete'])->name('assignments.complete');   // CALL sp_complete_assignment

Route::resource('services', ServiceController::class)->except('show');
Route::put('services/{service}/complete', [ServiceController::class, 'complete'])->name('services.complete');               // CALL sp_complete_service

Route::resource('maintenance-types', MaintenanceTypeController::class)->except('show');
