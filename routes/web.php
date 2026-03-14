<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;


$patients = [
    [
        'id' => 1022,
        'name' => 'Sarah Johnson',
        'gender' => 'Female',
        'age' => 29,
        'allergies' => 'Penicillin',
        'height' => '5\'6"',
        'weight' => '140 lbs',
        'last_visit' => '2024-01-10',
        'blood_type' => 'A+',
        'phone' => '+1 (555) 234-5678',
    ],
    [
        'id' => 5502,
        'name' => 'Robert Miller',
        'gender' => 'Male',
        'age' => 48,
        'allergies' => 'None',
        'height' => '5\'10"',
        'weight' => '180 lbs',
        'last_visit' => '2024-01-08',
        'blood_type' => 'O+',
        'phone' => '+1 (555) 901-2345',
    ],
    [
        'id' => 5503,
        'name' => 'Elena Rodriguez',
        'gender' => 'Female',
        'age' => 35,
        'allergies' => 'Sulfa drugs',
        'height' => '5\'4"',
        'weight' => '125 lbs',
        'last_visit' => '2024-01-05',
        'blood_type' => 'B+',
        'phone' => '+1 (555) 345-6789',
    ],
];

$consultations = [
    [
        'id' => 1,
        'patient_name' => 'Sarah Johnson',
        'status' => 'completed',
        'date' => '2024-01-15',
        'time' => '09:00',
        'duration' => '30 min',
        'chief_complaint' => 'Hypertension',
        'doctor_notes' => 'Patient condition stable. Continue medication plan.',
        'blood_pressure' => '118/76',
        'heart_rate' => '72',
        'temperature' => '36.7',
    ],
    [
        'id' => 2,
        'patient_name' => 'Robert Miller',
        'status' => 'Ready for Review',
        'date' => '2024-01-14',
        'time' => '11:30',
        'duration' => '45 min',
        'chief_complaint' => 'Blood pressure spikes',
        'doctor_notes' => 'Adjusted dosage and advised daily BP logs.',
        'blood_pressure' => '142/88',
        'heart_rate' => '78',
        'temperature' => '36.9',
    ],
    [
        'id' => 3,
        'patient_name' => 'Elena Rodriguez',
        'status' => 'Urgent',
        'date' => '2024-01-13',
        'time' => '14:00',
        'duration' => '35 min',
        'chief_complaint' => 'Shortness of breath',
        'doctor_notes' => 'Respiratory symptoms improved after treatment.',
        'blood_pressure' => '126/82',
        'heart_rate' => '82',
        'temperature' => '37.2',
    ],
];

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () use ($consultations) {
    return view('dashboard', ['consultations' => collect($consultations)]);
})->name('dashboard');

Route::get('/dashboard', function () {
    return redirect()->route('dashboard');
});

Route::get('/consultations', function () use ($consultations) {
    return view('consultations', ['consultations' => collect($consultations)]);
})->name('consultations.index');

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

Route::get('/patients', function () use ($patients) {
    return view('patients', ['patients' => collect($patients)]);
})->name('patients.index');

Route::get('/patients/{id}', function ($id) use ($patients, $consultations) {
    $patient = collect($patients)->firstWhere('id', (int) $id);

    if (! $patient) {
        abort(404);
    }

    return view('patient-profile', [
        'patient' => $patient,
        'consultations' => collect($consultations),
    ]);
})->name('patients.show');

// ---------- Reports Route ----------
Route::get('/reports', function () use ($consultations) {

    $totalConsultations = count($consultations);

    $completed = collect($consultations)->where('status', 'completed')->count();

    $completionRate = $totalConsultations > 0
        ? round(($completed / $totalConsultations) * 100)
        : 0;

    $categories = collect($consultations)
        ->groupBy('chief_complaint')
        ->map->count();

    return view('reports', [
        'totalConsultations' => $totalConsultations,
        'completionRate' => $completionRate,
        'categories' => $categories,
    ]);

})->name('reports');

Route::get('/settings', function () {
    return view('settings');
})->name('settings');

Route::get('/reports', [ReportController::class, 'index'])->name('reports');

Route::get('/reports/export', [ReportController::class, 'exportPdf'])->name('reports.export');