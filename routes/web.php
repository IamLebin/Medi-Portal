<?php

<<<<<<< Updated upstream
=======
use App\Models\Consultation;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;
>>>>>>> Stashed changes
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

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
        'ic_number'  => '900515-14-5566',
    ],
    [
        'id'         => 1002,
        'name'       => 'John Doe',
        'gender'     => 'Male',
        'age'        => 40,
        'allergies'  => 'Penicillin',
        'height'     => '5\'9"',
        'weight'     => '170 lbs',
        'last_visit' => '2024-01-12',
        'blood_type' => 'O+',
        'phone'      => '+1 (555) 123-4567',
        'ic_number'  => '850815-14-5566',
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
        'ic_number'  => '750101-14-5566',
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
        'ic_number'  => '880220-14-5566',
    ],
];

$consultations = [
    [
        'id'              => 1,
        'patient_id'      => 1022,
        'patient_name'    => 'Sarah Johnson',
        'status'          => 'completed',
        'date'            => '2026-03-10',
        'time'            => '09:00 AM',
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
        'status'          => 'completed',
        'date'            => '2026-03-12',
        'time'            => '11:30 AM',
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
        'status'          => 'completed',
        'date'            => '2026-03-14',
        'time'            => '02:00 PM',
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
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

<<<<<<< Updated upstream
Route::get('/', function () {
    return view('app');
});

// Catch all route to serve the React SPA
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
=======
// ── Consultations Index ────────────────────────────────────────────────────
Route::get('/consultations', function () use ($consultations, $patients) {
    $patientRows = Patient::query()
        ->orderBy('name')
        ->get()
        ->map(function (Patient $patient) {
            return [
                'id' => $patient->id,
                'name' => $patient->name,
                'gender' => $patient->gender,
                'age' => optional($patient->dob)->age,
                'allergies' => $patient->allergies ?: 'None',
                'phone' => $patient->phonenumber,
            ];
        })
        ->values();

    if ($patientRows->isEmpty()) {
        $patientRows = collect($patients)->values();
    }

    $consultationRows = Consultation::query()
        ->latest()
        ->get()
        ->map(function (Consultation $consultation) {
            $soap = json_decode((string) ($consultation->soap_json ?? ''), true) ?: [];
            $vitals = json_decode((string) ($consultation->vitals_extracted ?? ''), true) ?: [];

            return [
                'id' => $consultation->id,
                'patient_id' => null,
                'patient_name' => $consultation->patient_name ?: 'Unknown Patient',
                'status' => ! empty($soap) ? 'completed' : 'Ready for Review',
                'date' => optional($consultation->created_at)->format('Y-m-d') ?? now()->toDateString(),
                'time' => optional($consultation->created_at)->format('h:i A') ?? now()->format('h:i A'),
                'duration' => '30 min',
                'chief_complaint' => $soap['subjective'] ?? 'General consultation',
                'doctor_notes' => $soap['plan'] ?? $soap['objective'] ?? '',
                'blood_pressure' => (string) ($vitals['blood_pressure'] ?? ''),
                'heart_rate' => (string) ($vitals['heart_rate'] ?? ''),
                'temperature' => (string) ($vitals['temperature'] ?? ''),
            ];
        })
        ->values();

    $latestConsultationByPatient = $consultationRows
        ->groupBy('patient_id')
        ->map(fn($items) => $items->first());

    $timeSlots = ['09:00 AM', '10:30 AM', '11:15 AM', '01:00 PM', '02:30 PM'];
    $waitLabels = ['In 10 minutes', 'In 1 hour', 'In 2 hours', 'In 3 hours', 'In 4 hours'];

    $upcomingPatients = $patientRows
        ->take(5)
        ->values()
        ->map(function ($patient, $index) use ($latestConsultationByPatient, $timeSlots, $waitLabels) {
            $latestConsultation = $latestConsultationByPatient->get($patient['id']);

            return [
                'id' => $index + 1,
                'patient_id' => $patient['id'],
                'patient_name' => $patient['name'],
                'time' => $timeSlots[$index] ?? now()->addHours($index + 1)->format('h:i A'),
                'wait_label' => $waitLabels[$index] ?? 'Today',
                'type' => $latestConsultation ? 'Follow-up' : 'New Patient',
                'status' => 'Scheduled',
                'allergies' => array_filter(array_map('trim', explode(',', (string) ($patient['allergies'] ?? '')))),
                'consultation_id' => $latestConsultation['id'] ?? null,
                'start_url' => $latestConsultation
                    ? route('consultations.show', $latestConsultation['id'])
                    : route('consultations.create', ['patient_id' => $patient['id']]),
            ];
        })
        ->values();

    return view('consultations', [
        'consultations' => $consultationRows,
        'upcomingPatients' => $upcomingPatients,
    ]);
})->name('consultations.index');

// ── Dashboard ──────────────────────────────────────────────────────────────
Route::get('/', function () use ($consultations, $patients) {
    $patientRows = Patient::query()
        ->orderBy('name')
        ->get()
        ->map(function (Patient $patient) {
            return [
                'id' => $patient->id,
                'name' => $patient->name,
                'gender' => $patient->gender,
                'age' => optional($patient->dob)->age,
                'allergies' => $patient->allergies ?: 'None',
                'phone' => $patient->phonenumber,
                'ic_number' => $patient->ic_number,
            ];
        })
        ->values();

    if ($patientRows->isEmpty()) {
        $patientRows = collect($patients)->values();
    }

    $patientIdByName = $patientRows
        ->mapWithKeys(function ($row) {
            return [strtolower(trim((string) ($row['name'] ?? ''))) => $row['id']];
        })
        ->all();

    $consultationRows = Consultation::query()
        ->latest()
        ->get()
        ->map(function (Consultation $consultation) use ($patientIdByName) {
            $soap = json_decode((string) ($consultation->soap_json ?? ''), true) ?: [];
            $vitals = json_decode((string) ($consultation->vitals_extracted ?? ''), true) ?: [];
            $nameKey = strtolower(trim((string) ($consultation->patient_name ?? '')));

            return [
                'id' => $consultation->id,
                'patient_id' => $consultation->patient_id ?: ($patientIdByName[$nameKey] ?? null),
                'patient_name' => $consultation->patient_name ?: 'Unknown Patient',
                'status' => ! empty($soap) ? 'completed' : 'Ready for Review',
                'date' => optional($consultation->created_at)->format('Y-m-d') ?? now()->toDateString(),
                'time' => optional($consultation->created_at)->format('h:i A') ?? now()->format('h:i A'),
                'duration' => '30 min',
                'chief_complaint' => $soap['subjective'] ?? 'General consultation',
                'doctor_notes' => $soap['plan'] ?? $soap['objective'] ?? '',
                'blood_pressure' => (string) ($vitals['blood_pressure'] ?? ''),
                'heart_rate' => (string) ($vitals['heart_rate'] ?? ''),
                'temperature' => (string) ($vitals['temperature'] ?? ''),
            ];
        })
        ->values();

    if ($consultationRows->isEmpty()) {
        $consultationRows = collect($consultations)->values();
    }

    $latestConsultationByPatient = $consultationRows
        ->groupBy('patient_id')
        ->map(fn($items) => $items->first());

    $upcomingPatients = $patientRows
        ->take(5)
        ->values()
        ->map(function ($patient, $index) use ($latestConsultationByPatient) {
            $latestConsultation = $latestConsultationByPatient->get($patient['id']);

            $scheduledTime = now()->addMinutes(30 * ($index + 1));
            $waitMinutes = $scheduledTime->diffInMinutes(now());

            return [
                'id' => $index + 1,
                'patient_id' => $patient['id'],
                'patient_name' => $patient['name'],
                'time' => $scheduledTime->format('h:i A'),
                'wait_label' => $waitMinutes > 60 ? 'In ' . floor($waitMinutes / 60) . ' hours' : 'In ' . $waitMinutes . ' minutes',
                'type' => $latestConsultation ? 'Follow-up' : 'New Patient',
                'status' => 'Scheduled',
                'allergies' => array_filter(array_map('trim', explode(',', (string) ($patient['allergies'] ?? '')))),
                'consultation_id' => $latestConsultation['id'] ?? null,
                'start_url' => route('consultations.create', ['patient_id' => $patient['id']]),
            ];
        })
        ->values();

    $mostUpcomingConsultation = $upcomingPatients->first();
    $upcomingPatientsList = $upcomingPatients->skip(1)->values();

    $stats = [
        'completed_today'  => $consultationRows->where('date', now()->toDateString())->count(),
        'urgent_count'     => $upcomingPatients->where('status', 'Urgent')->count(),
        'upcoming_today'   => $upcomingPatients->count(),
        'avg_wait_minutes' => 18,
    ];

    $criticalInsight = $upcomingPatients->where('status', 'Urgent')->isNotEmpty()
        ? $upcomingPatients->where('status', 'Urgent')->count() . ' urgent patient(s) require immediate attention: '
          . $upcomingPatients->where('status', 'Urgent')->pluck('patient_name')->join(', ') . '.'
        : null;

    return view('dashboard', [
        'upcomingPatients' => $upcomingPatientsList,
        'mostUpcomingConsultation' => $mostUpcomingConsultation,
        'stats' => $stats,
        'criticalInsight' => $criticalInsight,
        'patients' => $patientRows,
        'consultations' => $consultationRows,
    ]);
})->name('dashboard');

// ── New Consultation ───────────────────────────────────────────────────────
Route::get('/consultations/new', function () use ($patients, $consultations) {
    $patientRows = Patient::query()
        ->orderBy('name')
        ->get()
        ->map(function (Patient $patient) {
            $heightCm = $patient->height_cm;
            $weightKg = $patient->weight_kg;
            $bmi = $patient->bmi;

            return [
                'id' => $patient->id,
                'name' => $patient->name,
                'gender' => $patient->gender,
                'age' => optional($patient->dob)->age,
                'allergies' => $patient->allergies ?: 'None',
                'phone' => $patient->phonenumber,
                'blood_type' => $patient->blood_type,
                'height' => $heightCm ? rtrim(rtrim(number_format((float) $heightCm, 2, '.', ''), '0'), '.') . ' cm' : null,
                'weight' => $weightKg ? rtrim(rtrim(number_format((float) $weightKg, 2, '.', ''), '0'), '.') . ' kg' : null,
                'bmi' => $bmi ? number_format((float) $bmi, 2, '.', '') : null,
                'height_cm' => $heightCm,
                'weight_kg' => $weightKg,
            ];
        })
        ->values();

    if ($patientRows->isEmpty()) {
        $patientRows = collect($patients)->values();
    }

    $patientIdByName = $patientRows
        ->mapWithKeys(function ($row) {
            return [strtolower(trim((string) ($row['name'] ?? ''))) => $row['id']];
        })
        ->all();

    $consultationRows = Consultation::query()
        ->latest()
        ->get()
        ->map(function (Consultation $consultation) use ($patientIdByName) {
            $vitals = json_decode((string) ($consultation->vitals_extracted ?? ''), true) ?: [];
            $nameKey = strtolower(trim((string) ($consultation->patient_name ?? '')));

            return [
                'patient_id' => $patientIdByName[$nameKey] ?? null,
                'blood_pressure' => (string) ($vitals['blood_pressure'] ?? ''),
                'heart_rate' => (string) ($vitals['heart_rate'] ?? ''),
                'temperature' => (string) ($vitals['temperature'] ?? ''),
                'date' => optional($consultation->created_at)->format('Y-m-d') ?? now()->toDateString(),
            ];
        })
        ->filter(fn($row) => ! empty($row['patient_id']))
        ->values();

    if ($consultationRows->isEmpty()) {
        $consultationRows = collect($consultations)->values();
    }

    $latestVitalsByPatient = $consultationRows
        ->sortByDesc('date')
        ->groupBy('patient_id')
        ->map(function ($items) {
            $latest = $items->first();

            return [
                'blood_pressure' => $latest['blood_pressure'] ?? '',
                'heart_rate' => $latest['heart_rate'] ?? '',
                'temperature' => $latest['temperature'] ?? '',
                'date' => $latest['date'] ?? '',
            ];
        })
        ->toArray();

    return view('new-consultation', [
        'patients' => $patientRows,
        'latestVitalsByPatient' => $latestVitalsByPatient,
        'selectedPatientId' => request()->filled('patient_id') ? (int) request('patient_id') : null,
    ]);
})->name('consultations.create');

Route::post('/consultations', function () {
    $validated = request()->validate([
        'patient_id' => 'required|integer',
        'transcript' => 'nullable|string',
        'sanitized_transcript' => 'nullable|string',
        'chief_complaint' => 'nullable|string',
        'doctor_notes' => 'nullable|string',
        'subjective' => 'nullable|string',
        'objective' => 'nullable|string',
        'assessment' => 'nullable|string',
        'plan' => 'nullable|string',
        'blood_pressure' => 'nullable|string',
        'heart_rate' => 'nullable|string',
        'temperature' => 'nullable|string',
        'duration' => 'nullable|string',
    ]);

    $patient = Patient::find((int) $validated['patient_id']);
    if (! $patient) {
        return back()->withErrors(['patient_id' => 'Selected patient was not found.'])->withInput();
    }

    $rawTranscript = trim((string) ($validated['sanitized_transcript'] ?? ''));
    if ($rawTranscript === '') {
        $rawTranscript = trim((string) ($validated['transcript'] ?? ''));
    }

    $soap = [
        'subjective' => (string) ($validated['subjective'] ?? ''),
        'objective' => (string) ($validated['objective'] ?? ''),
        'assessment' => (string) ($validated['assessment'] ?? ''),
        'plan' => (string) ($validated['plan'] ?? ''),
    ];

    $vitalSourceText = implode(' ', array_filter([
        $rawTranscript,
        (string) ($validated['doctor_notes'] ?? ''),
        $soap['objective'],
    ]));

    $bloodPressure = trim((string) ($validated['blood_pressure'] ?? ''));
    if ($bloodPressure === '' && preg_match('/\b(\d{2,3}\s*\/\s*\d{2,3})\b/', $vitalSourceText, $bpMatch) === 1) {
        $bloodPressure = preg_replace('/\s+/', '', $bpMatch[1]) ?: $bloodPressure;
    }

    $heartRate = trim((string) ($validated['heart_rate'] ?? ''));
    if ($heartRate === '' && preg_match('/(?:heart\s*rate|hr|pulse)\s*[:=]?\s*(\d{2,3})\b/i', $vitalSourceText, $hrMatch) === 1) {
        $heartRate = $hrMatch[1];
    }

    $temperature = trim((string) ($validated['temperature'] ?? ''));
    if ($temperature === '' && preg_match('/(?:temp(?:erature)?)\s*[:=]?\s*(\d{2}(?:\.\d)?)\b/i', $vitalSourceText, $tempMatch) === 1) {
        $temperature = $tempMatch[1];
    }

    $vitals = [
        'blood_pressure' => $bloodPressure,
        'heart_rate' => $heartRate,
        'temperature' => $temperature,
    ];

    $now = now();
    $consultationColumns = Schema::getColumnListing('consultations');

    $payload = [
        'patient_id' => $patient->id,
        'patient_name' => $patient->name,
        'user_id' => $patient->id,
        'raw_transcript' => $rawTranscript,
        'subjective' => $soap['subjective'],
        'objective' => $soap['objective'],
        'assessment' => $soap['assessment'],
        'plan' => $soap['plan'],
        'soap_json' => json_encode($soap),
        'vitals_extracted' => json_encode($vitals),
        'chief_complaint' => (string) ($validated['chief_complaint'] ?? ''),
        'doctor_notes' => (string) ($validated['doctor_notes'] ?? ''),
        'blood_pressure' => $vitals['blood_pressure'],
        'heart_rate' => $vitals['heart_rate'],
        'temperature' => $vitals['temperature'],
        'status' => 'completed',
        'duration' => (string) ($validated['duration'] ?? '30 min'),
        'consultation_date' => $now->toDateString(),
        'created_at' => $now,
        'updated_at' => $now,
    ];

    $insertData = array_intersect_key($payload, array_flip($consultationColumns));
    $insertedId = DB::table('consultations')->insertGetId($insertData);

    return redirect()
        ->route('consultations.show', $insertedId)
        ->with('success', 'Consultation saved successfully.');
})->name('consultations.store');

// ── Consultation Show ──────────────────────────────────────────────────────
Route::get('/consultations/{id}', function ($id) use ($consultations, $patients) {
    $consultationModel = Consultation::query()->find((int) $id);

    if ($consultationModel) {
        $soap = json_decode((string) ($consultationModel->soap_json ?? ''), true) ?: [];
        $vitals = json_decode((string) ($consultationModel->vitals_extracted ?? ''), true) ?: [];
        $resolvedPatientId = null;

        if (Schema::hasColumn('consultations', 'user_id') && ! empty($consultationModel->user_id)) {
            $resolvedPatientId = (int) $consultationModel->user_id;
        }

        if (! $resolvedPatientId) {
            $resolvedPatientId = Patient::query()
                ->where('name', (string) ($consultationModel->patient_name ?? ''))
                ->value('id');
        }

        $consultation = [
            'id' => $consultationModel->id,
            'patient_id' => $resolvedPatientId,
            'patient_name' => $consultationModel->patient_name ?? 'Unknown Patient',
            'status' => ! empty($soap) ? 'completed' : 'Ready for Review',
            'date' => optional($consultationModel->created_at)->format('Y-m-d') ?? now()->toDateString(),
            'time' => optional($consultationModel->created_at)->format('h:i A') ?? now()->format('h:i A'),
            'duration' => '30 min',
            'chief_complaint' => $soap['subjective'] ?? 'General consultation',
            'doctor_notes' => $soap['objective'] ?? '',
            'blood_pressure' => (string) ($vitals['blood_pressure'] ?? ''),
            'heart_rate' => (string) ($vitals['heart_rate'] ?? ''),
            'temperature' => (string) ($vitals['temperature'] ?? ''),
        ];
    } else {
        $consultation = collect($consultations)->firstWhere('id', (int) $id);
    }

    if (! $consultation) {
        abort(404);
    }

    $patientRows = Patient::query()
        ->orderBy('name')
        ->get()
        ->map(function (Patient $patient) {
            $heightCm = $patient->height_cm;
            $weightKg = $patient->weight_kg;
            $bmi = $patient->bmi;

            return [
                'id' => $patient->id,
                'name' => $patient->name,
                'gender' => $patient->gender,
                'age' => optional($patient->dob)->age,
                'allergies' => $patient->allergies ?: 'None',
                'phone' => $patient->phonenumber,
                'blood_type' => $patient->blood_type,
                'height' => $heightCm ? rtrim(rtrim(number_format((float) $heightCm, 2, '.', ''), '0'), '.') . ' cm' : null,
                'weight' => $weightKg ? rtrim(rtrim(number_format((float) $weightKg, 2, '.', ''), '0'), '.') . ' kg' : null,
                'bmi' => $bmi ? number_format((float) $bmi, 2, '.', '') : null,
                'height_cm' => $heightCm,
                'weight_kg' => $weightKg,
            ];
        })
        ->values();

    if ($patientRows->isEmpty()) {
        $patientRows = collect($patients)->values();
    }

    $patientIdByName = $patientRows
        ->mapWithKeys(function ($row) {
            return [strtolower(trim((string) ($row['name'] ?? ''))) => $row['id']];
        })
        ->all();

    $consultationRows = Consultation::query()
        ->latest()
        ->get()
        ->map(function (Consultation $row) use ($patientIdByName) {
            $vitals = json_decode((string) ($row->vitals_extracted ?? ''), true) ?: [];
            $nameKey = strtolower(trim((string) ($row->patient_name ?? '')));

            return [
                'patient_id' => $patientIdByName[$nameKey] ?? null,
                'blood_pressure' => (string) ($vitals['blood_pressure'] ?? ''),
                'heart_rate' => (string) ($vitals['heart_rate'] ?? ''),
                'temperature' => (string) ($vitals['temperature'] ?? ''),
                'date' => optional($row->created_at)->format('Y-m-d') ?? now()->toDateString(),
            ];
        })
        ->filter(fn($row) => ! empty($row['patient_id']))
        ->values();

    if ($consultationRows->isEmpty()) {
        $consultationRows = collect($consultations)->values();
    }

    $latestVitalsByPatient = $consultationRows
        ->sortByDesc('date')
        ->groupBy('patient_id')
        ->map(function ($items) {
            $latest = $items->first();

            return [
                'blood_pressure' => $latest['blood_pressure'] ?? '',
                'heart_rate' => $latest['heart_rate'] ?? '',
                'temperature' => $latest['temperature'] ?? '',
                'date' => $latest['date'] ?? '',
            ];
        })
        ->toArray();

    return view('new-consultation', [
        'patients' => $patientRows,
        'consultation' => $consultation,
        'latestVitalsByPatient' => $latestVitalsByPatient,
        'selectedPatientId' => $consultation['patient_id'] ?? null,
    ]);
})->name('consultations.show');

// ── Patients Index ─────────────────────────────────────────────────────────
Route::get('/patients', function () use ($patients) {
    $search = trim((string) request('search', ''));

    $patientRows = Patient::query()
        ->when($search !== '', function ($query) use ($search) {
            $like = '%' . $search . '%';

            $query->where(function ($inner) use ($like) {
                $inner->where('name', 'like', $like)
                    ->orWhere('patient_id', 'like', $like)
                    ->orWhere('phonenumber', 'like', $like)
                    ->orWhere('ic_number', 'like', $like);
            });
        })
        ->orderBy('name')
        ->get()
        ->map(function (Patient $patient) {
            $lastConsultation = \App\Models\Consultation::where('patient_id', $patient->id)->latest()->first();
            $lastVisit = $lastConsultation ? $lastConsultation->created_at : null;

            return [
                'id' => $patient->id,
                'name' => $patient->name,
                'gender' => $patient->gender,
                'age' => optional($patient->dob)->age,
                'allergies' => $patient->allergies ?: 'None',
                'phone' => $patient->phonenumber,
                'ic_number' => $patient->ic_number,
                'last_visit' => $lastVisit ? $lastVisit->toDateString() : null,
            ];
        })
        ->values();

    if ($patientRows->isEmpty()) {
        $fallbackRows = collect($patients)
            ->when($search !== '', function ($collection) use ($search) {
                $needle = mb_strtolower($search);

                return $collection->filter(function (array $row) use ($needle) {
                    $haystacks = [
                        mb_strtolower((string) ($row['name'] ?? '')),
                        mb_strtolower((string) ($row['id'] ?? '')),
                        mb_strtolower((string) ($row['phone'] ?? '')),
                    ];

                    foreach ($haystacks as $value) {
                        if (str_contains($value, $needle)) {
                            return true;
                        }
                    }

                    return false;
                });
            })
            ->values();

        $patientRows = $fallbackRows;
    }

    return view('patients', ['patients' => $patientRows]);
})->name('patients.index');

Route::get('/patients/create', function () {
    return view('patients-create');
})->name('patients.create');

Route::post('/patients', function () {
    $validated = request()->validate([
        'name' => 'required|string|max:255',
        'patient_id' => 'required|string|max:255|unique:patients,patient_id',
        'ic_number' => 'required|string|max:255|unique:patients,ic_number',
        'phonenumber' => 'nullable|string|max:255',
        'gender' => 'required|string|max:50',
        'dob' => 'required|date',
        'allergies' => 'nullable|string|max:1000',
    ]);

    Patient::create($validated);

    return redirect()
        ->route('patients.index')
        ->with('success', 'Patient created successfully.');
})->name('patients.store');

Route::get('/patients/{id}/edit', function ($id) {
    $patient = Patient::find((int) $id);

    if (! $patient) {
        abort(404);
    }

    return view('patients-edit', [
        'patient' => $patient,
    ]);
})->name('patients.edit');

Route::put('/patients/{id}', function ($id) {
    $patient = Patient::find((int) $id);

    if (! $patient) {
        abort(404);
    }

    $validated = request()->validate([
        'name' => 'required|string|max:255',
        'patient_id' => 'required|string|max:255|unique:patients,patient_id,' . $patient->id,
        'ic_number' => 'required|string|max:255|unique:patients,ic_number,' . $patient->id,
        'phonenumber' => 'nullable|string|max:255',
        'gender' => 'required|string|max:50',
        'dob' => 'required|date',
        'allergies' => 'nullable|string|max:1000',
        'blood_type' => 'nullable|string|max:20',
        'height_cm' => 'nullable|numeric|min:0|max:300',
        'weight_kg' => 'nullable|numeric|min:0|max:500',
        'bmi' => 'nullable|numeric|min:0|max:200',
    ]);

    $patient->update($validated);

    return redirect()
        ->route('patients.show', $patient->id)
        ->with('success', 'Patient profile updated successfully.');
})->name('patients.update');

// ── Patient Profile ────────────────────────────────────────────────────────
Route::get('/patients/{id}', function ($id) use ($patients, $consultations) {
    $patientModel = Patient::find((int) $id);

    if ($patientModel) {
        $consultationColumns = Schema::getColumnListing('consultations');
        $hasPatientIdColumn = in_array('patient_id', $consultationColumns, true);
        $hasPatientNameColumn = in_array('patient_name', $consultationColumns, true);
        $hasConsultationDateColumn = in_array('consultation_date', $consultationColumns, true);
        $hasUserIdColumn = in_array('user_id', $consultationColumns, true);

        $consultationQuery = Consultation::query();

        if ($hasUserIdColumn && $hasPatientIdColumn && $hasPatientNameColumn) {
            $consultationQuery->where(function ($query) use ($patientModel) {
                $query->where('user_id', $patientModel->id)
                    ->orWhere('patient_id', $patientModel->id)
                    ->orWhere('patient_name', $patientModel->name);
            });
        } elseif ($hasUserIdColumn && $hasPatientIdColumn) {
            $consultationQuery->where(function ($query) use ($patientModel) {
                $query->where('user_id', $patientModel->id)
                    ->orWhere('patient_id', $patientModel->id);
            });
        } elseif ($hasUserIdColumn && $hasPatientNameColumn) {
            $consultationQuery->where(function ($query) use ($patientModel) {
                $query->where('user_id', $patientModel->id)
                    ->orWhere('patient_name', $patientModel->name);
            });
        } elseif ($hasPatientIdColumn && $hasPatientNameColumn) {
            $consultationQuery->where(function ($query) use ($patientModel) {
                $query->where('patient_id', $patientModel->id)
                    ->orWhere('patient_name', $patientModel->name);
            });
        } elseif ($hasUserIdColumn) {
            $consultationQuery->where('user_id', $patientModel->id);
        } elseif ($hasPatientIdColumn) {
            $consultationQuery->where('patient_id', $patientModel->id);
        } elseif ($hasPatientNameColumn) {
            $consultationQuery->where('patient_name', $patientModel->name);
        }

        $latestConsultationModel = (clone $consultationQuery)->latest()->first();
        $heightCm = $patientModel->height_cm;
        $weightKg = $patientModel->weight_kg;
        $bmi = $patientModel->bmi;

        $patient = [
            'id' => $patientModel->id,
            'name' => $patientModel->name,
            'gender' => $patientModel->gender,
            'age' => optional($patientModel->dob)->age,
            'allergies' => $patientModel->allergies ?: 'None',
            'height' => $heightCm ? rtrim(rtrim(number_format((float) $heightCm, 2, '.', ''), '0'), '.') . ' cm' : null,
            'weight' => $weightKg ? rtrim(rtrim(number_format((float) $weightKg, 2, '.', ''), '0'), '.') . ' kg' : null,
            'last_visit' => optional($latestConsultationModel?->created_at)->toDateString()
                ?? optional($patientModel->updated_at)->toDateString()
                ?? now()->toDateString(),
            'blood_type' => $patientModel->blood_type,
            'bmi' => $bmi ? number_format((float) $bmi, 2, '.', '') : null,
            'phone' => $patientModel->phonenumber,
            'ic' => $patientModel->ic_number,
            'patient_id' => $patientModel->patient_id,
            'dob' => optional($patientModel->dob)->toDateString(),
        ];

        $patientConsultations = $consultationQuery
            ->latest()
            ->take(5)
            ->get()
            ->map(function (Consultation $consultation) use ($hasConsultationDateColumn) {
                $soap = json_decode((string) ($consultation->soap_json ?? ''), true) ?: [];
                $vitals = json_decode((string) ($consultation->vitals_extracted ?? ''), true) ?: [];

                $bloodPressure = trim((string) ($consultation->blood_pressure ?? ''));
                if ($bloodPressure === '') {
                    $bloodPressure = trim((string) ($vitals['blood_pressure'] ?? ''));
                }

                $heartRate = trim((string) ($consultation->heart_rate ?? ''));
                if ($heartRate === '') {
                    $heartRate = trim((string) ($vitals['heart_rate'] ?? ''));
                }

                $temperature = trim((string) ($consultation->temperature ?? ''));
                if ($temperature === '') {
                    $temperature = trim((string) ($vitals['temperature'] ?? ''));
                }

                $chiefComplaint = trim((string) ($consultation->chief_complaint ?? ''));
                if ($chiefComplaint === '') {
                    $chiefComplaint = trim((string) ($soap['subjective'] ?? ''));
                }

                $doctorNotes = trim((string) ($consultation->doctor_notes ?? ''));
                if ($doctorNotes === '') {
                    $doctorNotes = trim((string) ($soap['objective'] ?? ''));
                }
                if ($doctorNotes === '') {
                    $doctorNotes = trim((string) ($soap['assessment'] ?? ''));
                }

                return [
                    'id' => $consultation->id,
                    'date' => $hasConsultationDateColumn
                        ? ((string) ($consultation->consultation_date ?: optional($consultation->created_at)->format('Y-m-d') ?: now()->toDateString()))
                        : ((string) (optional($consultation->created_at)->format('Y-m-d') ?: now()->toDateString())),
                    'chief_complaint' => $chiefComplaint !== '' ? $chiefComplaint : 'General Checkup',
                    'doctor_notes' => $doctorNotes !== '' ? $doctorNotes : 'No notes recorded.',
                    'blood_pressure' => $bloodPressure,
                    'heart_rate' => $heartRate,
                    'temperature' => $temperature,
                ];
            })
            ->sortByDesc('date')
            ->values()
            ->all();
    } else {
        $patient = collect($patients)->firstWhere('id', (int) $id);

        if (! $patient) {
            abort(404);
        }

        $patientConsultations = array_slice(
            array_filter($consultations, fn($c) => $c['patient_id'] === $patient['id']),
            0, 5
        );
    }

    return view('patient-profile', [
        'patient'       => $patient,
        'consultations' => array_values($patientConsultations),
    ]);
})->name('patients.show');

// ── Reports & Settings ─────────────────────────────────────────────────────
Route::get('/reports', function () use ($consultations, $patients) {
    $consultationCollection = collect($consultations);

    $totalConsultations = $consultationCollection->count();
    $consultationsToday = $consultationCollection
        ->where('date', now()->format('Y-m-d'))
        ->count();

    $completedCount = $consultationCollection
        ->filter(fn($c) => strtolower((string) ($c['status'] ?? '')) === 'completed')
        ->count();

    $completionRate = $totalConsultations > 0
        ? (int) round(($completedCount / $totalConsultations) * 100)
        : 0;

    $categories = $consultationCollection
        ->groupBy(fn($c) => $c['status'] ?? 'Uncategorized')
        ->map(fn($items) => $items->count())
        ->toArray();

    return view('reports', [
        'consultationsToday' => $consultationsToday,
        'totalConsultations' => $totalConsultations,
        'completionRate' => $completionRate,
        'categories' => $categories,
        'patients' => $patients,
    ]);
})->name('reports');

Route::get('/reports/export', function () use ($consultations) {
    $header = "Consultation ID,Patient Name,Status,Date,Time,Chief Complaint";

    $rows = collect($consultations)->map(function ($c) {
        $fields = [
            $c['id'] ?? '',
            $c['patient_name'] ?? '',
            $c['status'] ?? '',
            $c['date'] ?? '',
            $c['time'] ?? '',
            $c['chief_complaint'] ?? '',
        ];

        return collect($fields)
            ->map(fn($v) => '"' . str_replace('"', '""', (string) $v) . '"')
            ->join(',');
    })->implode("\n");

    $csv = $header . "\n" . $rows . "\n";

    return response($csv, 200, [
        'Content-Type' => 'text/csv; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename="reports-export.csv"',
    ]);
})->name('reports.export');

Route::get('/report-patient-log', function () {
    return redirect()->route('patients.index');
})->name('report-patient-log');

Route::get('/settings', function () {
    return view('settings');
})->name('settings');
>>>>>>> Stashed changes
