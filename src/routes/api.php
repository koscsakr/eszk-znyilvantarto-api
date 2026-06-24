<?php

use App\Http\Controllers\DeviceTypeController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ContractDeviceController;
use Illuminate\Support\Facades\Route;

Route::apiResource('devices', DeviceTypeController::class)->parameters([
    'devices' => 'deviceType'
]);

Route::apiResource('contracts', ContractController::class);

Route::post('contracts/{contract}/devices', [ContractDeviceController::class, 'attach']);

Route::delete('contracts/{contract}/devices', [ContractDeviceController::class, 'detach']);
