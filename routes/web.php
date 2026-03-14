<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Api\ConsultationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Dashboard and Home
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'consultations' => [],
    ]);
})->name('dashboard');

// Consultations
Route::get('/consultations', [ConsultationController::class, 'index'])->name('consultations.index');
Route::get('/consultations/new', [ConsultationController::class, 'create'])->name('consultations.create');
Route::post('/consultations', [ConsultationController::class, 'store'])->name('consultations.store');
Route::get('/consultations/{id}', [ConsultationController::class, 'show'])->name('consultations.show');

// Patients
Route::get('/patients', [ReportController::class, 'patientsList'])->name('patients.index');
Route::get('/patients/{id}', [ReportController::class, 'showPatientProfile'])->name('patients.show');

// Reports
Route::get('/reports', [ReportController::class, 'index'])->name('reports');
Route::get('/reports/export', [ReportController::class, 'exportPdf'])->name('reports.export');
Route::get('/reports/patient/{id}', [ReportController::class, 'showPatientReport'])->name('reports.patient.show');

// Settings
Route::get('/settings', function () {
    return view('settings');
})->name('settings');

Route::get('/report-patient-log', [ReportController::class, 'patientLog'])->name('report-patient-log');