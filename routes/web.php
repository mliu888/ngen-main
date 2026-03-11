<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    DashboardController,
    CustomerController,
    VehicleController,
    InvoiceController,
    InventoryController,
    AppointmentController,
    MaintenanceRecordController,
    CustomerAuthController,
    CustomerPortalController,
    MechanicToolsController,
    AiToolsController,
    TechnicianController,
    TimeClockController,
    WorkOrderDisplayController,
    AuthController,
    ServiceRequestController,
    SelfCheckInController,
    PickupJobController,
    ReferralController,
    SettingsController,
    PaymentController
};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Customer Portal Routes
|--------------------------------------------------------------------------
*/

// Customer Authentication (Guest)
Route::prefix('portal')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('portal.login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('portal.login.submit');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('portal.register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('portal.register.submit');
});

// Customer Portal (Authenticated)
Route::prefix('portal')->middleware('customer.auth')->group(function () {
    Route::get('/dashboard', [CustomerPortalController::class, 'dashboard'])->name('portal.dashboard');
    Route::get('/service-history', [CustomerPortalController::class, 'serviceHistory'])->name('portal.service-history');
    Route::get('/invoices', [CustomerPortalController::class, 'invoices'])->name('portal.invoices');
    Route::get('/invoices/{id}', [CustomerPortalController::class, 'showInvoice'])->name('portal.invoice.show');
    Route::get('/invoices/{id}/download', [CustomerPortalController::class, 'downloadInvoice'])->name('portal.invoice.download');
    Route::get('/book-appointment', [CustomerPortalController::class, 'bookAppointment'])->name('portal.book-appointment');
    Route::post('/book-appointment', [CustomerPortalController::class, 'storeAppointment'])->name('portal.book-appointment.submit');
    Route::get('/api/available-slots', [CustomerPortalController::class, 'getAvailableSlots'])->name('portal.api.available-slots');
    Route::get('/vehicles', [CustomerPortalController::class, 'vehicles'])->name('portal.vehicles');
    Route::get('/profile', [CustomerPortalController::class, 'profile'])->name('portal.profile');
    Route::put('/profile', [CustomerPortalController::class, 'updateProfile'])->name('portal.profile.update');
    Route::post('/profile/change-password', [CustomerPortalController::class, 'changePassword'])->name('portal.profile.change-password');
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('portal.logout');
});

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Public homepage
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('home');

// Public service request form
Route::post('/service-request', [ServiceRequestController::class, 'store'])->name('service-request.store');

// Walk-in self check-in kiosk (public, mobile-friendly)
Route::get('/check-in', [SelfCheckInController::class, 'show'])->name('self-checkin.show');
Route::post('/check-in', [SelfCheckInController::class, 'store'])->name('self-checkin.store');
Route::get('/check-in/done', [SelfCheckInController::class, 'confirmation'])->name('self-checkin.confirmation');

// Referral partner pickup request form (public)
Route::get('/refer/{referralSource:slug}', [ReferralController::class, 'showForm'])->name('referral.form');
Route::post('/refer/{referralSource:slug}', [ReferralController::class, 'submitForm'])->name('referral.submit');
Route::get('/refer/{referralSource:slug}/thanks', [ReferralController::class, 'thanks'])->name('referral.thanks');

// Public job tracker (token-based, no login)
Route::get('/track/{token}', [ReferralController::class, 'trackJob'])->name('track.show');

// Public tire lookup and vehicle APIs (same as admin)
Route::post('/api/tire-lookup', [ServiceRequestController::class, 'tireLookup'])->name('tire-lookup');
Route::post('/api/decode-vin', [ServiceRequestController::class, 'decodeVin'])->name('public.decode-vin');
Route::get('/api/vehicle-makes', [ServiceRequestController::class, 'getVehicleMakes'])->name('public.vehicle-makes');
Route::get('/api/vehicle-models', [ServiceRequestController::class, 'getVehicleModels'])->name('public.vehicle-models');

// Public estimate approval
Route::get('/estimate/{token}', [MaintenanceRecordController::class, 'showEstimate'])->name('estimate.show');
Route::post('/estimate/{token}/approve', [MaintenanceRecordController::class, 'approveEstimate'])->name('estimate.approve');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Staff Dashboard Routes (Protected)
|--------------------------------------------------------------------------
*/

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');
Route::get('/reports', [DashboardController::class, 'reports'])->name('dashboard.reports')->middleware('auth');
Route::get('/reports/sales', [DashboardController::class, 'salesReport'])->name('dashboard.sales-report')->middleware('auth');

// Protected routes group
Route::middleware(['auth'])->group(function () {

// Customers
Route::resource('customers', CustomerController::class);
Route::get('/customers/{customer}/reminders', [CustomerController::class, 'reminders'])->name('customers.reminders');
Route::get('/api/customers/search', [CustomerController::class, 'search'])->name('customers.search');

// Vehicles
Route::resource('vehicles', VehicleController::class);
Route::get('/vehicles/{vehicle}/diagnostics', [VehicleController::class, 'diagnostics'])->name('vehicles.diagnostics');
Route::get('/vehicles/{vehicle}/nhtsa', [VehicleController::class, 'nhtsaData'])->name('vehicles.nhtsa');
Route::post('/vehicles/{vehicle}/analyze-dtc', [VehicleController::class, 'analyzeDTC'])->name('vehicles.analyze-dtc');

// Invoices
Route::resource('invoices', InvoiceController::class);
Route::post('/invoices/{invoice}/items', [InvoiceController::class, 'addItem'])->name('invoices.add-item');
Route::post('/invoices/{invoice}/payment', [InvoiceController::class, 'markAsPaid'])->name('invoices.mark-paid');
Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');
Route::post('/api/invoices/labor-estimate', [InvoiceController::class, 'getLaborEstimate'])->name('invoices.labor-estimate');

// Inventory
Route::resource('inventory', InventoryController::class);
Route::post('/inventory/{item}/adjust', [InventoryController::class, 'adjustStock'])->name('inventory.adjust-stock');
Route::get('/inventory/reports/reorder', [InventoryController::class, 'reorderReport'])->name('inventory.reorder-report');
Route::post('/api/inventory/find-suppliers', [InventoryController::class, 'findSuppliers'])->name('inventory.find-suppliers');

// Appointments
Route::resource('appointments', AppointmentController::class);
Route::get('/appointments-calendar', [AppointmentController::class, 'calendar'])->name('appointments.calendar');
Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.update-status');
Route::post('/api/appointments/check-availability', [AppointmentController::class, 'checkAvailability'])->name('appointments.check-availability');
Route::post('/appointments/{appointment}/reminder', [AppointmentController::class, 'sendReminder'])->name('appointments.send-reminder');

// Work Orders (formerly Maintenance Records)
Route::resource('work-orders', MaintenanceRecordController::class)->names([
    'index' => 'work-orders.index',
    'create' => 'work-orders.create',
    'store' => 'work-orders.store',
    'show' => 'work-orders.show',
    'edit' => 'work-orders.edit',
    'update' => 'work-orders.update',
    'destroy' => 'work-orders.destroy'
]);

// Work Order Line Items & Estimates
Route::prefix('work-orders/{workOrder}')->group(function () {
    Route::post('/items', [MaintenanceRecordController::class, 'addItem'])->name('work-orders.add-item');
    Route::delete('/items/{item}', [MaintenanceRecordController::class, 'removeItem'])->name('work-orders.remove-item');
    Route::patch('/items/{item}', [MaintenanceRecordController::class, 'updateItem'])->name('work-orders.update-item');
    Route::post('/send-estimate', [MaintenanceRecordController::class, 'sendEstimate'])->name('work-orders.send-estimate');
    Route::post('/convert-to-invoice', [MaintenanceRecordController::class, 'convertToInvoice'])->name('work-orders.convert-to-invoice');
});

// Technicians
Route::resource('technicians', TechnicianController::class);

// Service Requests (Admin Management)
Route::prefix('service-requests')->group(function () {
    Route::get('/', [ServiceRequestController::class, 'index'])->name('service-requests.index');
    Route::get('/{serviceRequest}', [ServiceRequestController::class, 'show'])->name('service-requests.show');
    Route::patch('/{serviceRequest}/status', [ServiceRequestController::class, 'updateStatus'])->name('service-requests.update-status');
    Route::patch('/{serviceRequest}/notes', [ServiceRequestController::class, 'updateNotes'])->name('service-requests.update-notes');
    Route::delete('/{serviceRequest}', [ServiceRequestController::class, 'destroy'])->name('service-requests.destroy');
});

// Pickup Jobs (admin shop view)
Route::prefix('pickup-jobs')->group(function () {
    Route::get('/',                               [PickupJobController::class, 'index'])->name('pickup-jobs.index');
    Route::get('/create',                         [PickupJobController::class, 'create'])->name('pickup-jobs.create');
    Route::post('/',                              [PickupJobController::class, 'store'])->name('pickup-jobs.store');
    Route::get('/{pickupJob}',                    [PickupJobController::class, 'show'])->name('pickup-jobs.show');
    Route::patch('/{pickupJob}/status',           [PickupJobController::class, 'updateStatus'])->name('pickup-jobs.update-status');
    Route::patch('/{pickupJob}/assign-driver',    [PickupJobController::class, 'assignDriver'])->name('pickup-jobs.assign-driver');
    Route::patch('/{pickupJob}/pricing',          [PickupJobController::class, 'updatePricing'])->name('pickup-jobs.update-pricing');
    Route::patch('/{pickupJob}/payment',          [PickupJobController::class, 'recordPayment'])->name('pickup-jobs.record-payment');
    Route::post('/{pickupJob}/signature',         [PickupJobController::class, 'saveSignature'])->name('pickup-jobs.save-signature');
    Route::get('/{pickupJob}/invoice',            [PickupJobController::class, 'invoice'])->name('pickup-jobs.invoice');
    Route::delete('/{pickupJob}',                 [PickupJobController::class, 'destroy'])->name('pickup-jobs.destroy');
});

// Driver Mobile UI (auth-protected, mobile-first pages)
Route::prefix('driver')->group(function () {
    Route::get('/',                            [PickupJobController::class, 'driverIndex'])->name('driver.index');
    Route::get('/job/{pickupJob}',             [PickupJobController::class, 'driverShow'])->name('driver.show');
    Route::patch('/job/{pickupJob}',           [PickupJobController::class, 'driverUpdate'])->name('driver.update');
    Route::patch('/job/{pickupJob}/payment',   [PickupJobController::class, 'recordPayment'])->name('driver.record-payment');
    Route::post('/job/{pickupJob}/signature',  [PickupJobController::class, 'saveSignature'])->name('driver.save-signature');
});

// Settings & Referral Partner Management (admin)
Route::prefix('settings')->group(function () {
    Route::get('/',                                                 [SettingsController::class, 'index'])->name('settings.index');
    Route::patch('/',                                               [SettingsController::class, 'update'])->name('settings.update');

    // Referral partner CRUD
    Route::get('/referrals',                                        [ReferralController::class, 'index'])->name('settings.referrals.index');
    Route::post('/referrals',                                       [ReferralController::class, 'store'])->name('settings.referrals.store');
    Route::get('/referrals/{referralSource}',                       [ReferralController::class, 'show'])->name('settings.referrals.show');
    Route::patch('/referrals/{referralSource}',                     [ReferralController::class, 'update'])->name('settings.referrals.update');
    Route::delete('/referrals/{referralSource}',                    [ReferralController::class, 'destroy'])->name('settings.referrals.destroy');

    // Printable referral card
    Route::get('/referrals/{referralSource}/card',                  [ReferralController::class, 'printCard'])->name('settings.referrals.card');

    // Commission management
    Route::post('/referrals/{referralSource}/pay-all',              [ReferralController::class, 'payAllCommissions'])->name('settings.referrals.pay-all');
    Route::patch('/commissions/{commission}/approve',               [ReferralController::class, 'approveCommission'])->name('settings.commissions.approve');
    Route::patch('/commissions/{commission}/pay',                   [ReferralController::class, 'payCommission'])->name('settings.commissions.pay');

    // Payment gateway settings
    Route::patch('/payment-settings',                               [SettingsController::class, 'updatePayment'])->name('settings.payment');
});

// Payment Gateway Routes (Valor EMV + MX Merchant)
Route::prefix('payment')->name('payment.')->group(function () {
    Route::post('valor/initiate', [PaymentController::class, 'initiate'])->name('valor.initiate');
    Route::post('valor/status',   [PaymentController::class, 'pollStatus'])->name('valor.status');
    Route::post('valor/cancel',   [PaymentController::class, 'cancel'])->name('valor.cancel');
    Route::post('valor/refund',   [PaymentController::class, 'refund'])->name('valor.refund');
    Route::post('valor/void',     [PaymentController::class, 'voidTxn'])->name('valor.void');
});

// Time Clock
Route::prefix('timeclock')->group(function () {
    Route::get('/', [TimeClockController::class, 'index'])->name('timeclock.index');
    Route::post('/clock-in', [TimeClockController::class, 'clockIn'])->name('timeclock.clock-in');
    Route::post('/clock-out', [TimeClockController::class, 'clockOut'])->name('timeclock.clock-out');
    Route::get('/history', [TimeClockController::class, 'history'])->name('timeclock.history');
});

// Work Order Display System (KDS)
Route::prefix('kds')->group(function () {
    Route::get('/', [WorkOrderDisplayController::class, 'index'])->name('kds.index');
    Route::post('/work-orders/{workOrder}/status', [WorkOrderDisplayController::class, 'updateStatus'])->name('kds.update-status');
    Route::post('/work-orders/{workOrder}/assign', [WorkOrderDisplayController::class, 'assignTechnician'])->name('kds.assign-technician');
    Route::get('/refresh', [WorkOrderDisplayController::class, 'refresh'])->name('kds.refresh');
});

/*
|--------------------------------------------------------------------------
| API Routes (for AJAX requests)
|--------------------------------------------------------------------------
*/

Route::prefix('api')->group(function () {
    // Customer search autocomplete
    Route::get('/customers/search', [CustomerController::class, 'search']);

    // VIN decoder
    Route::post('/vehicles/decode-vin', [VehicleController::class, 'decodeVin'])->name('vehicles.decode-vin');

    // Get models by make
    Route::get('/vehicles/models-by-make', [VehicleController::class, 'getModelsByMake'])->name('vehicles.models-by-make');

    // Appointment availability
    Route::post('/appointments/check-availability', [AppointmentController::class, 'checkAvailability']);
});

/*
|--------------------------------------------------------------------------
| Mechanic Tools API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('api/mechanic-tools')->group(function () {
    Route::post('/decode-vin', [MechanicToolsController::class, 'decodeVin'])->name('api.mechanic-tools.decode-vin');
    Route::post('/labor-estimate', [MechanicToolsController::class, 'getLaborEstimate'])->name('api.mechanic-tools.labor-estimate');
    Route::post('/diagnose-code', [MechanicToolsController::class, 'diagnoseCode'])->name('api.mechanic-tools.diagnose-code');
    Route::post('/nearby-shops', [MechanicToolsController::class, 'findNearbyShops'])->name('api.mechanic-tools.nearby-shops');
    Route::get('/makes', [MechanicToolsController::class, 'getMakes'])->name('api.mechanic-tools.makes');
    Route::get('/models', [MechanicToolsController::class, 'getModels'])->name('api.mechanic-tools.models');
});

/*
|--------------------------------------------------------------------------
| AI Tools API Routes (Gemini-powered)
|--------------------------------------------------------------------------
*/

Route::prefix('api/ai-tools')->group(function () {
    Route::post('/diagnose-code', [AiToolsController::class, 'diagnoseCode'])->name('api.ai-tools.diagnose-code');
    Route::post('/labor-parts', [AiToolsController::class, 'getLaborAndParts'])->name('api.ai-tools.labor-parts');
    Route::post('/repair-videos', [AiToolsController::class, 'getRepairVideos'])->name('api.ai-tools.repair-videos');
    Route::post('/generate-schematic', [AiToolsController::class, 'generateSchematic'])->name('api.ai-tools.generate-schematic');
    Route::post('/decode-vin', [AiToolsController::class, 'decodeVin'])->name('api.ai-tools.decode-vin');
});

// End of auth protected group
});
