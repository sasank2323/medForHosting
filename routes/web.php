<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\MedicalDocumentController;
use App\Http\Controllers\MonitorDashboardController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserDashboardController;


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

// Public Routes
Route::get('/', [HospitalController::class, 'index'])->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Hospital Routes (Public View)
Route::get('/hospitals', [HospitalController::class, 'index'])->name('hospitals.index');
Route::get('/hospitals/{hospital}', [HospitalController::class, 'show'])->name('hospitals.show');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    // User Dashboard
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Review Routes (Patients Only)
    Route::middleware(['role:patient'])->group(function () {
        Route::get('/reviews/create', [ReviewController::class, 'create'])->name('reviews.create');
        Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    });

    // Review Routes (All Authenticated Users)
    Route::get('/reviews/{review}', [ReviewController::class, 'show'])->name('reviews.show');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Document Routes
    Route::delete('/documents/{document}', [MedicalDocumentController::class, 'destroy'])->name('documents.destroy');
});

// Monitor Routes
Route::middleware(['auth', 'role:monitor'])->prefix('monitor')->name('monitor.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [MonitorDashboardController::class, 'index'])->name('dashboard');

    // Hospital Management
    Route::get('/hospitals', [MonitorDashboardController::class, 'hospitals'])->name('hospitals');
    Route::get('/hospitals/create', [HospitalController::class, 'create'])->name('hospitals.create');
    Route::post('/hospitals', [HospitalController::class, 'store'])->name('hospitals.store');
    Route::get('/hospitals/{hospital}/edit', [HospitalController::class, 'edit'])->name('hospitals.edit');
    Route::put('/hospitals/{hospital}', [HospitalController::class, 'update'])->name('hospitals.update');
    Route::delete('/hospitals/{hospital}', [HospitalController::class, 'destroy'])->name('hospitals.destroy');

    // Doctor Management
    Route::get('/doctors', [MonitorDashboardController::class, 'doctors'])->name('doctors');
    Route::get('/doctors/create', [DoctorController::class, 'create'])->name('doctors.create');
    Route::post('/doctors', [DoctorController::class, 'store'])->name('doctors.store');
    Route::get('/doctors/{doctor}/edit', [DoctorController::class, 'edit'])->name('doctors.edit');
    Route::put('/doctors/{doctor}', [DoctorController::class, 'update'])->name('doctors.update');
    Route::delete('/doctors/{doctor}', [DoctorController::class, 'destroy'])->name('doctors.destroy');

    // Review Moderation
    Route::get('/reviews', [MonitorDashboardController::class, 'reviews'])->name('reviews');

    // Document Moderation
    Route::get('/documents', [MonitorDashboardController::class, 'documents'])->name('documents');
    Route::patch('/documents/{document}/status', [MedicalDocumentController::class, 'updateStatus'])->name('documents.update-status');

    // User Management
    Route::get('/users', [MonitorDashboardController::class, 'users'])->name('users');
    Route::patch('/users/{user}/suspend', [MonitorDashboardController::class, 'suspendUser'])->name('users.suspend');
    Route::patch('/users/{user}/activate', [MonitorDashboardController::class, 'activateUser'])->name('users.activate');
});

// API Routes for AJAX
Route::middleware(['auth'])->prefix('api')->group(function () {
    Route::get('/hospitals/{hospital}/doctors', function (\App\Models\Hospital $hospital) {
        return $hospital->doctors()->select('id', 'name', 'specialization')->get();
    });
});
