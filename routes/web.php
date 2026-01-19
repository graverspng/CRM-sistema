<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\InspectionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/cases', [CaseController::class, 'index'])->name('cases.index');
    Route::get('/cases/{case}', [CaseController::class, 'show'])->name('cases.show');
    Route::post('/cases/{case}/status', [CaseController::class, 'updateStatus'])
        ->middleware('role:inspector,analyst,admin')
        ->name('cases.status');
    Route::post('/cases/{case}/cargo', [CaseController::class, 'storeCargoItem'])
        ->middleware('role:inspector,admin')
        ->name('cases.cargo.store');
    Route::post('/cases/{case}/risk', [CaseController::class, 'recalculateRisk'])
        ->middleware('role:analyst,admin')
        ->name('cases.risk');
    Route::post('/cases/{case}/assign', [CaseController::class, 'assign'])
        ->middleware('role:admin')
        ->name('cases.assign');

    Route::post('/cases/{case}/inspections', [InspectionController::class, 'store'])
        ->middleware('role:inspector,analyst,admin')
        ->name('inspections.store');
    Route::post('/inspections/{inspection}/decision', [InspectionController::class, 'updateDecision'])
        ->middleware('role:inspector,admin')
        ->name('inspections.decision');

    Route::get('/cases/{case}/documents/upload-url', [DocumentController::class, 'createSignedUpload'])
        ->middleware('role:broker,inspector,analyst,admin')
        ->name('documents.upload-url');
    Route::post('/cases/{case}/documents', [DocumentController::class, 'store'])
        ->middleware(['signed', 'role:broker,inspector,analyst,admin'])
        ->name('documents.store');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
});
