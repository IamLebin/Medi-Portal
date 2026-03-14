<?php

use App\Http\Controllers\Api\ConsultationController;
use App\Http\Controllers\Api\PatientController as ApiPatientController;
use App\Http\Controllers\ReportController;
use App\Models\Consultation;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

$mapPatient = function (Patient $patient): array {
    $dob = $patient->dob ? Carbon::parse($patient->dob) : null;
    $lastVisit = $patient->last_visit ? Carbon::parse($patient->last_visit) : now();

    return [
        'id' => $patient->id,
        'name' => $patient->name,
        'phone' => $patient->phonenumber,
        'allergies' => $patient->allergies,
        'gender' => $patient->gender ?? 'Unknown',
        'age' => $dob ? $dob->age : 0,
        'last_visit' => $lastVisit->format('Y-m-d'),
        'height' => $patient->height,
        'weight' => $patient->weight,
    ];
};

$mapConsultation = function (Consultation $consultation): array {
    $consultation->loadMissing('patient');
    $consultationDate = $consultation->consultation_date ?? $consultation->created_at ?? now();

    return [
        'id' => $consultation->id,
        'patient_name' => optional($consultation->patient)->name ?? 'Unknown Patient',
        'status' => $consultation->status ?? 'scheduled',
        'date' => Carbon::parse($consultationDate)->format('Y-m-d'),
        'time' => Carbon::parse($consultationDate)->format('H:i'),
        'duration' => $consultation->duration ?? '30 min',
        'notes' => $consultation->doctor_notes ?? $consultation->raw_transcript ?? '',
        'diagnosis' => $consultation->assessment ?? '',
        'treatment' => $consultation->plan ?? '',
        'chief_complaint' => $consultation->chief_complaint ?? ($consultation->subjective ?? 'General consultation'),
    ];
};

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () use ($mapConsultation, $mapPatient) {
    $consultations = Consultation::with('patient')
        ->latest('consultation_date')
        ->latest()
        ->get()
        ->map($mapConsultation)
        ->values();

    $patients = Patient::query()
        ->orderBy('name')
        ->get()
        ->map($mapPatient)
        ->values();

    $upcomingPatients = Consultation::with('patient')
        ->whereNotNull('consultation_date')
        ->orderBy('consultation_date')
        ->take(3)
        ->get()
        ->map(function (Consultation $consultation, int $index) {
            $consultationDate = $consultation->consultation_date ?? $consultation->created_at ?? now();

            return [
                'id' => $consultation->id,
                'patient_name' => optional($consultation->patient)->name ?? 'Unknown Patient',
                'time' => Carbon::parse($consultationDate)->format('h:i A'),
                'wait_label' => $index === 0 ? 'Next available' : 'Upcoming',
                'type' => 'Consultation',
                'status' => 'Scheduled',
                'allergies' => array_values(array_filter(array_map('trim', explode(',', (string) optional($consultation->patient)->allergies)))),
            ];
        })
        ->values();

    $today = now()->toDateString();
    $completedToday = $consultations->filter(fn ($consultation) => strtolower((string) $consultation['status']) === 'completed' && $consultation['date'] === $today)->count();
    $upcomingToday = $consultations->where('date', $today)->count();
    $urgentCount = $consultations->filter(fn ($consultation) => strtolower((string) $consultation['status']) === 'urgent')->count();

    return view('dashboard', [
        'consultations' => $consultations,
        'upcomingPatients' => $upcomingPatients,
        'patients' => $patients,
        'criticalInsight' => null,
        'stats' => [
            'completed_today' => $completedToday,
            'upcoming_today' => $upcomingToday,
            'avg_wait_minutes' => 0,
            'urgent_count' => $urgentCount,
        ],
    ]);
})->name('dashboard');

Route::get('/consultations', function () use ($mapConsultation) {
    $consultations = Consultation::with('patient')
        ->latest('consultation_date')
        ->latest()
        ->get()
        ->map($mapConsultation)
        ->values();

    $upcomingPatients = Consultation::with('patient')
        ->whereNotNull('consultation_date')
        ->orderBy('consultation_date')
        ->take(3)
        ->get()
        ->map(function (Consultation $consultation, int $index) {
            $consultationDate = $consultation->consultation_date ?? $consultation->created_at ?? now();

            return [
                'id' => $consultation->id,
                'patient_name' => optional($consultation->patient)->name ?? 'Unknown Patient',
                'time' => Carbon::parse($consultationDate)->format('h:i A'),
                'wait_label' => $index === 0 ? 'Next available' : 'Upcoming',
                'type' => 'Consultation',
                'status' => 'Scheduled',
                'allergies' => array_values(array_filter(array_map('trim', explode(',', (string) optional($consultation->patient)->allergies)))),
            ];
        })
        ->values();

    return view('consultations', [
        'consultations' => $consultations,
        'upcomingPatients' => $upcomingPatients,
    ]);
})->name('consultations.index');

Route::get('/consultations/new', [ConsultationController::class, 'create'])->name('consultations.create');
Route::post('/consultations', [ConsultationController::class, 'store'])->name('consultations.store');
Route::get('/consultations/{id}', [ConsultationController::class, 'show'])->name('consultations.show');
Route::get('/consultations/{id}/edit', [ConsultationController::class, 'edit'])->name('consultations.edit');
Route::put('/consultations/{id}', [ConsultationController::class, 'update'])->name('consultations.update');

Route::get('/patients', [ReportController::class, 'patientsList'])->name('patients.index');
Route::post('/patients', [ApiPatientController::class, 'store'])->name('patients.store');
Route::put('/patients/{id}', [ApiPatientController::class, 'update'])->name('patients.update');
Route::get('/patients/{id}', [ReportController::class, 'showPatientProfile'])->name('patients.show');

Route::get('/reports', [ReportController::class, 'index'])->name('reports');
Route::get('/reports/export', [ReportController::class, 'exportPdf'])->name('reports.export');
Route::get('/reports/patient/{id}', [ReportController::class, 'showPatientReport'])->name('reports.patient.show');

Route::get('/settings', function () {
    return view('settings');
})->name('settings');

Route::get('/report-patient-log', [ReportController::class, 'patientLog'])->name('report-patient-log');
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');