<?php

use App\Http\Controllers\PortalController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

<<<<<<< HEAD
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
=======
$patients = [
    [
        'id'         => 1022,
        'name'       => 'Sarah Johnson',
        'gender'     => 'Female',
        'age'        => 29,
        'allergies'  => 'Penicillin',
        'height'     => '5\'6"',
        'weight'     => '140 lbs',
        'last_visit' => '2024-01-10',
        'blood_type' => 'A+',
        'phone'      => '+1 (555) 234-5678',
    ],
    [
        'id'         => 5502,
        'name'       => 'Robert Miller',
        'gender'     => 'Male',
        'age'        => 48,
        'allergies'  => 'None',
        'height'     => '5\'10"',
        'weight'     => '180 lbs',
        'last_visit' => '2024-01-08',
        'blood_type' => 'O+',
        'phone'      => '+1 (555) 901-2345',
    ],
    [
        'id'         => 5503,
        'name'       => 'Elena Rodriguez',
        'gender'     => 'Female',
        'age'        => 35,
        'allergies'  => 'Sulfa drugs',
        'height'     => '5\'4"',
        'weight'     => '125 lbs',
        'last_visit' => '2024-01-05',
        'blood_type' => 'B+',
        'phone'      => '+1 (555) 345-6789',
    ],
];

$consultations = [
    [
        'id'              => 1,
        'patient_id'      => 1022,
        'patient_name'    => 'Sarah Johnson',
        'status'          => 'completed',
        'date'            => '2024-01-15',
        'time'            => '09:00',
        'duration'        => '30 min',
        'chief_complaint' => 'Routine follow-up',
        'doctor_notes'    => 'Patient condition stable. Continue medication plan.',
        'blood_pressure'  => '118/76',
        'heart_rate'      => '72',
        'temperature'     => '36.7',
    ],
    [
        'id'              => 2,
        'patient_id'      => 5502,
        'patient_name'    => 'Robert Miller',
        'status'          => 'Ready for Review',
        'date'            => '2024-01-14',
        'time'            => '11:30',
        'duration'        => '45 min',
        'chief_complaint' => 'Blood pressure spikes',
        'doctor_notes'    => 'Adjusted dosage and advised daily BP logs.',
        'blood_pressure'  => '142/88',
        'heart_rate'      => '78',
        'temperature'     => '36.9',
    ],
    [
        'id'              => 3,
        'patient_id'      => 5503,
        'patient_name'    => 'Elena Rodriguez',
        'status'          => 'Urgent',
        'date'            => '2024-01-13',
        'time'            => '14:00',
        'duration'        => '35 min',
        'chief_complaint' => 'Shortness of breath',
        'doctor_notes'    => 'Respiratory symptoms improved after treatment.',
        'blood_pressure'  => '126/82',
        'heart_rate'      => '82',
        'temperature'     => '37.2',
    ],
];

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ── Consultations Index ────────────────────────────────────────────────────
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

// ── New Consultation ───────────────────────────────────────────────────────
Route::get('/consultations/new', function () use ($patients) {
    return view('new-consultation', ['patients' => $patients]);
})->name('consultations.create');

Route::post('/consultations', function () {
    return redirect()->route('consultations.index');
})->name('consultations.store');

// ── Consultation Show ──────────────────────────────────────────────────────
Route::get('/consultations/{id}', function ($id) use ($consultations) {
    $consultation = collect($consultations)->firstWhere('id', (int) $id);

    if (! $consultation) {
        abort(404);
    }

    return view('consultation.active', ['consultation' => $consultation]);
})->name('consultations.show');

// ── Patients Index ─────────────────────────────────────────────────────────
Route::get('/patients', function () use ($patients) {
    return view('patients', ['patients' => collect($patients)]);
})->name('patients.index');

// ── Patient Profile ────────────────────────────────────────────────────────
Route::get('/patients/{id}', function ($id) use ($patients, $consultations) {
    $patient = collect($patients)->firstWhere('id', (int) $id);

    if (! $patient) {
        abort(404);
    }

    $patientConsultations = array_slice(
        array_filter($consultations, fn($c) => $c['patient_id'] === $patient['id']),
        0, 5
    );

    return view('patient-profile', [
        'patient'       => $patient,
        'consultations' => array_values($patientConsultations),
    ]);
})->name('patients.show');

// ── Reports & Settings ─────────────────────────────────────────────────────
Route::get('/reports', function () {
    return view('reports');
})->name('reports');

Route::get('/settings', function () {
    return view('settings');
})->name('settings');
>>>>>>> origin/master
