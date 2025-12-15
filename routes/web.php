<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MedicalStaffController;
use App\Http\Controllers\PharmacistController;

Route::get('/', function () {
    return view('landingpage');
});

// Authentication Routes
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Dashboard Route (Protected by authentication)
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Individual dashboard routes (Protected by role)
Route::get('/admindashboard', function () {
    return view('admindashboard.admindashboard');
})->middleware(['auth', 'role:admin'])->name('admindashboard');

Route::get('/pharmacistdashboard', function () {
    return view('pharmacistdashboard.pharmacistdashboard');
})->middleware(['auth', 'role:pharmacist'])->name('pharmacistdashboard');

Route::get('/medicalstaff', function () {
    return view('medicalstaffdashboard.medicalstaff');
})->middleware(['auth', 'role:medical_staff'])->name('medicalstaff');

Route::get('/inventorystaff', function () {
    return view('inventorystaffdashboard.inventorystaff');
})->middleware(['auth', 'role:inventory_staff'])->name('inventorystaff');

// Inventory API Routes (Protected by inventory_staff role)
Route::middleware(['auth', 'role:inventory_staff'])->group(function () {
    // Overview
    Route::get('/api/inventory/overview', [InventoryController::class, 'getOverview']);
    
    // Stock Levels
    Route::get('/api/inventory/stock-levels', [InventoryController::class, 'getStockLevels']);
    
    // Issuance Logs
    Route::get('/api/inventory/issuance-logs', [InventoryController::class, 'getIssuanceLogs']);
    Route::post('/api/inventory/log-issuance', [InventoryController::class, 'logIssuance']);
    
    // Stock Adjustments
    Route::get('/api/inventory/adjustment-logs', [InventoryController::class, 'getAdjustmentLogs']);
    Route::post('/api/inventory/adjust-stock', [InventoryController::class, 'adjustStock']);
    
    // Reorder Monitoring
    Route::get('/api/inventory/reorder-monitoring', [InventoryController::class, 'getReorderMonitoring']);
    
    // Items Management
    Route::post('/api/inventory/items', [InventoryController::class, 'storeItem']);
    Route::put('/api/inventory/items/{item}', [InventoryController::class, 'updateItem']);
    
    // Suppliers
    Route::get('/api/inventory/suppliers', [InventoryController::class, 'getSuppliers']);
});

// Medical Staff API Routes (Protected by medical_staff role)
Route::middleware(['auth', 'role:medical_staff'])->group(function () {
    // 2.1 Request Item Dashboard
    Route::get('/api/medical/available-items', [MedicalStaffController::class, 'getAvailableItems']);
    Route::post('/api/medical/submit-request', [MedicalStaffController::class, 'submitRequest']);
    Route::get('/api/medical/categories', [MedicalStaffController::class, 'getCategories']);
    
    // 2.2 My Requests Dashboard
    Route::get('/api/medical/my-requests', [MedicalStaffController::class, 'getMyRequests']);
    Route::post('/api/medical/acknowledge-receipt', [MedicalStaffController::class, 'acknowledgeReceipt']);
    Route::get('/api/medical/request-history', [MedicalStaffController::class, 'getRequestHistory']);
});

// Pharmacist API Routes (Protected by pharmacist role)
Route::middleware(['auth', 'role:pharmacist'])->group(function () {
    // 3.1 Prescription Dispensing Dashboard
    Route::get('/api/pharmacist/approved-prescriptions', [PharmacistController::class, 'getApprovedPrescriptions']);
    Route::get('/api/pharmacist/prescription-detail/{prescriptionId}', [PharmacistController::class, 'getPrescriptionDetail']);
    Route::post('/api/pharmacist/dispense-medicines', [PharmacistController::class, 'dispenseMedicines']);
    Route::post('/api/pharmacist/record-return', [PharmacistController::class, 'recordReturn']);
    Route::get('/api/pharmacist/dispensing-overview', [PharmacistController::class, 'getDispensingOverview']);
    
    // 3.2 Medicine Expiry & Batch Dashboard
    Route::get('/api/pharmacist/medicine-batches', [PharmacistController::class, 'getMedicineBatches']);
    Route::get('/api/pharmacist/expiry-alerts', [PharmacistController::class, 'getExpiryAlerts']);
    Route::get('/api/pharmacist/returned-restocked', [PharmacistController::class, 'getReturnedAndRestocked']);
});

// Admin API Routes (Protected by admin role)
Route::middleware(['auth', 'role:admin'])->group(function () {
    // 4.1 User & Activity Log Dashboard
    Route::get('/api/admin/activity-logs', [AdminController::class, 'getActivityLogs']);
    Route::get('/api/admin/stock-transaction-history', [AdminController::class, 'getStockTransactionHistory']);
    Route::get('/api/admin/activity-alerts', [AdminController::class, 'getActivityAlerts']);
    
    // 4.2 Supplier & Category Management Dashboard
    Route::get('/api/admin/suppliers', [AdminController::class, 'getSuppliers']);
    Route::get('/api/admin/categories', [AdminController::class, 'getCategories']);
    Route::get('/api/admin/supplier-performance', [AdminController::class, 'getSupplierPerformance']);
    
    // 4.3 System Health & Data Overview Dashboard
    Route::get('/api/admin/users-per-role', [AdminController::class, 'getUsersPerRole']);
    Route::get('/api/admin/system-stats', [AdminController::class, 'getSystemStats']);
    Route::get('/api/admin/system-alerts', [AdminController::class, 'getSystemAlerts']);
    Route::get('/api/admin/dashboard-overview', [AdminController::class, 'getDashboardOverview']);
});
