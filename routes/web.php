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
        'upcomingPatients' => [],
        'patients' => [],
        'criticalInsight' => null,
        'stats' => [
            'completed_today' => 0,
            'upcoming_today' => 0,
            'avg_wait_minutes' => 0,
            'urgent_count' => 0,
        ],
    ]);
})->name('dashboard');

// Consultations
Route::get('/consultations', function () {
    $consultations = collect([
        [
            'id' => 1,
            'patient_name' => 'Sarah Johnson',
            'status' => 'completed',
            'date' => '2024-01-15',
            'time' => '09:00',
            'duration' => '30 min',
            'notes' => 'Regular checkup - patient reports feeling well',
            'diagnosis' => 'Healthy',
            'treatment' => 'Continue current medication',
        ],
        [
            'id' => 2,
            'patient_name' => 'Robert Miller',
            'status' => 'in-progress',
            'date' => '2024-01-15',
            'time' => '10:30',
            'duration' => '45 min',
            'notes' => 'Follow-up for hypertension',
            'diagnosis' => 'Hypertension - controlled',
            'treatment' => 'Adjust medication dosage',
        ],
        [
            'id' => 3,
            'patient_name' => 'Elena Rodriguez',
            'status' => 'scheduled',
            'date' => '2024-01-15',
            'time' => '14:00',
            'duration' => '30 min',
            'notes' => 'Annual physical examination',
            'diagnosis' => '',
            'treatment' => '',
        ],
        [
            'id' => 4,
            'patient_name' => 'Marcus Chen',
            'status' => 'scheduled',
            'date' => '2024-01-16',
            'time' => '11:00',
            'duration' => '30 min',
            'notes' => 'Diabetes follow-up',
            'diagnosis' => '',
            'treatment' => '',
        ],
    ]);

    $upcomingPatients = collect([
        [
            'id' => 1,
            'patient_name' => 'Sarah Johnson',
            'time' => '09:00 AM',
            'wait_label' => 'In 10 minutes',
            'type' => 'Follow-up',
            'status' => 'Scheduled',
            'allergies' => ['Penicillin'],
        ],
        [
            'id' => 2,
            'patient_name' => 'Robert Miller',
            'time' => '10:30 AM',
            'wait_label' => 'In 1 hour',
            'type' => 'Check-up',
            'status' => 'Scheduled',
            'allergies' => [],
        ],
        [
            'id' => 3,
            'patient_name' => 'Elena Rodriguez',
            'time' => '11:15 AM',
            'wait_label' => 'In 2 hours',
            'type' => 'New Patient',
            'status' => 'Scheduled',
            'allergies' => ['Sulfa drugs', 'Shellfish'],
        ],
    ]);

    return view('consultations', [
        'consultations' => $consultations,
        'upcomingPatients' => $upcomingPatients,
    ]);
})->name('consultations.index');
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
// Catch all route to serve the React SPA
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
