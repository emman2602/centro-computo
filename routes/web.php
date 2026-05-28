<?php

use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MaintenanceController;
use App\Models\Equipment;
use App\Models\Location;
use App\Models\Maintenance;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $locationsCount = Location::count();
    $equipmentCount = Equipment::count();
    $maintenanceCount = Maintenance::count();

    $equipmentInMaintenanceCount = Equipment::where('status', 'En mantenimiento')->count();

    return view('dashboard', compact(
        'locationsCount',
        'equipmentCount',
        'maintenanceCount',
        'equipmentInMaintenanceCount'
    ));
})->name('dashboard');


Route::resource('locations', LocationController::class);
Route::resource('equipment', EquipmentController::class);
Route::resource('maintenances', MaintenanceController::class);

