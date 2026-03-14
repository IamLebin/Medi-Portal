<?php

use App\Http\Controllers\PortalController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'dashboard'])->name('dashboard');

Route::get('/consultations', [PortalController::class, 'consultations'])->name('consultations.index');
Route::get('/consultations/create', [PortalController::class, 'createConsultation'])->name('consultations.create');
Route::post('/consultations', [PortalController::class, 'storeConsultation'])->name('consultations.store');
Route::get('/consultations/{id}', [PortalController::class, 'showConsultation'])->name('consultations.show');
Route::get('/consultations/{id}/edit', [PortalController::class, 'editConsultation'])->name('consultations.edit');
Route::put('/consultations/{id}', [PortalController::class, 'updateConsultation'])->name('consultations.update');

Route::get('/reports', [PortalController::class, 'reports'])->name('reports');
Route::get('/settings', [PortalController::class, 'settings'])->name('settings');

// Patient directory (list)
Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');

// Show the create patient form
Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');

// Save a new patient
Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');

// Show a specific patient's profile and their SOAP notes
Route::get('/patients/{id}', [PatientController::class, 'show'])->name('patients.show');
