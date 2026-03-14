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
Route::get('/consultations', function () use ($consultations, $patients) {

    $upcomingPatients = collect([
        [
            'id'           => 1,
            'patient_name' => 'Sarah Johnson',
            'time'         => '09:00 AM',
            'wait_label'   => 'In 10 minutes',
            'type'         => 'Follow-up',
            'status'       => 'Scheduled',
            'allergies'    => ['Penicillin'],
        ],
        [
            'id'           => 2,
            'patient_name' => 'Robert Miller',
            'time'         => '10:30 AM',
            'wait_label'   => 'In 1 hour',
            'type'         => 'Check-up',
            'status'       => 'Scheduled',
            'allergies'    => [],
        ],
        [
            'id'           => 3,
            'patient_name' => 'Elena Rodriguez',
            'time'         => '11:15 AM',
            'wait_label'   => 'In 2 hours',
            'type'         => 'New Patient',
            'status'       => 'Scheduled',
            'allergies'    => ['Sulfa drugs', 'Shellfish'],
        ],
        [
            'id'           => 4,
            'patient_name' => 'Marcus Chen',
            'time'         => '01:00 PM',
            'wait_label'   => 'In 3 hours',
            'type'         => 'Follow-up',
            'status'       => 'Scheduled',
            'allergies'    => [],
        ],
        [
            'id'           => 5,
            'patient_name' => 'Priya Patel',
            'time'         => '02:30 PM',
            'wait_label'   => 'In 4 hours',
            'type'         => 'Check-up',
            'status'       => 'Scheduled',
            'allergies'    => ['Latex'],
        ],
    ]);

    return view('consultations', [
        'consultations'    => collect($consultations),
        'upcomingPatients' => $upcomingPatients,
    ]);
})->name('consultations.index');

// ── Dashboard ──────────────────────────────────────────────────────────────
Route::get('/', function () use ($consultations, $patients) {

    $upcomingPatients = collect([
        [
            'id'           => 1,
            'patient_name' => 'Sarah Johnson',
            'time'         => '09:00 AM',
            'wait_label'   => 'In 10 minutes',
            'type'         => 'Follow-up',
            'status'       => 'Scheduled',
            'allergies'    => ['Penicillin'],
        ],
        [
            'id'           => 2,
            'patient_name' => 'Robert Miller',
            'time'         => '10:30 AM',
            'wait_label'   => 'In 1 hour',
            'type'         => 'Check-up',
            'status'       => 'Urgent',
            'allergies'    => [],
        ],
        [
            'id'           => 3,
            'patient_name' => 'Elena Rodriguez',
            'time'         => '11:15 AM',
            'wait_label'   => 'In 2 hours',
            'type'         => 'New Patient',
            'status'       => 'Scheduled',
            'allergies'    => ['Sulfa drugs', 'Shellfish'],
        ],
        [
            'id'           => 4,
            'patient_name' => 'Marcus Chen',
            'time'         => '01:00 PM',
            'wait_label'   => 'In 3 hours',
            'type'         => 'Follow-up',
            'status'       => 'Ready for Review',
            'allergies'    => [],
        ],
        [
            'id'           => 5,
            'patient_name' => 'Priya Patel',
            'time'         => '02:30 PM',
            'wait_label'   => 'In 4 hours',
            'type'         => 'Check-up',
            'status'       => 'Scheduled',
            'allergies'    => ['Latex'],
        ],
    ]);

    $stats = [
        'completed_today'  => collect($consultations)->where('status', 'completed')->count(),
        'urgent_count'     => $upcomingPatients->where('status', 'Urgent')->count(),
        'upcoming_today'   => $upcomingPatients->count(),
        'avg_wait_minutes' => 18,
    ];

    $criticalInsight = $upcomingPatients->where('status', 'Urgent')->isNotEmpty()
        ? $upcomingPatients->where('status', 'Urgent')->count() . ' urgent patient(s) require immediate attention: '
          . $upcomingPatients->where('status', 'Urgent')->pluck('patient_name')->join(', ') . '.'
        : null;

    return view('dashboard', compact('upcomingPatients', 'stats', 'criticalInsight', 'patients', 'consultations'));
})->name('dashboard');

Route::get('/consultations/new', function () use ($patients) {
    return view('new-consultation', ['patients' => $patients]);
})->name('consultations.create');

Route::post('/consultations', function () {
    return redirect()->route('consultations.index');
})->name('consultations.store');

Route::get('/consultations/{id}', function ($id) use ($consultations) {
    $consultation = collect($consultations)->firstWhere('id', (int) $id);

    if (! $consultation) {
        abort(404);
    }

    return view('consultation.active', ['consultation' => $consultation]);
})->name('consultations.show');

Route::get('/consultation/active', function () {
    return view('consultation.active');
});

Route::get('/patients', function () use ($patients) {
    return view('patients', ['patients' => collect($patients)]);
})->name('patients.index');

Route::get('/patients/{id}', function ($id) use ($patients, $consultations) {
    $patient = collect($patients)->firstWhere('id', (int) $id);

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
// Catch all route to serve the React SPA
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
