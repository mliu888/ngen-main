<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\CheckInController;
use App\Http\Controllers\Api\WorkOrderController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public Authentication Routes
Route::prefix('auth')->group(function () {
    Route::post('/employee/login', [AuthController::class, 'employeeLogin']);
    Route::post('/customer/login', [AuthController::class, 'customerLogin']);
    Route::post('/customer/register', [AuthController::class, 'customerRegister']);
});

// Protected Employee/Technician Routes
Route::middleware(['auth:sanctum'])->prefix('employee')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'employeeProfile']);

    // Check-in workflow
    Route::prefix('checkin')->group(function () {
        Route::post('/search-customer', [CheckInController::class, 'searchCustomer']);
        Route::get('/customer/{customerId}/vehicles', [CheckInController::class, 'getCustomerVehicles']);
        Route::post('/find-vehicle', [CheckInController::class, 'findVehicle']);
        Route::post('/checkin', [CheckInController::class, 'checkIn']);
        Route::post('/upload-photo', [CheckInController::class, 'uploadPhoto']);
        Route::post('/decode-vin', [CheckInController::class, 'decodeVin']);
    });

    // Work Orders (for mechanics)
    Route::prefix('work-orders')->group(function () {
        Route::get('/', [WorkOrderController::class, 'index']);
        Route::get('/today', [WorkOrderController::class, 'today']);
        Route::get('/{id}', [WorkOrderController::class, 'show']);
        Route::patch('/{id}/status', [WorkOrderController::class, 'updateStatus']);
        Route::post('/{id}/assign', [WorkOrderController::class, 'assign']);
        Route::post('/{id}/maintenance', [WorkOrderController::class, 'addMaintenanceRecord']);
    });

    // Vehicle Management (Employee access)
    Route::apiResource('vehicles', VehicleController::class)->names('api.vehicles');
    Route::get('vehicles/{id}/photos', [VehicleController::class, 'photos']);

    // Appointment Management (Employee access)
    Route::apiResource('appointments', AppointmentController::class)->names('api.appointments');
    Route::get('appointments/slots/available', [AppointmentController::class, 'availableSlots']);
});

// Protected Customer Routes
Route::middleware(['auth:sanctum'])->prefix('customer')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [CustomerController::class, 'profile']);
    Route::put('/profile', [CustomerController::class, 'updateProfile']);
    Route::post('/change-password', [CustomerController::class, 'changePassword']);

    // Customer's vehicles
    Route::get('/vehicles', [CustomerController::class, 'vehicles']);

    // Customer's invoices
    Route::get('/invoices', [CustomerController::class, 'invoices']);

    // Customer's appointments
    Route::get('/appointments', [AppointmentController::class, 'index']);
    Route::post('/appointments', [AppointmentController::class, 'store']);
    Route::get('/appointments/{id}', [AppointmentController::class, 'show']);
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy']);
    Route::get('/appointments/slots/available', [AppointmentController::class, 'availableSlots']);
});
