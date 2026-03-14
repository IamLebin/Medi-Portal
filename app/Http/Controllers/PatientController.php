<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PatientController extends Controller
{
    protected $patients = [
        [
            'id' => 1,
            'name' => 'Sarah Johnson',
            'age' => 34,
            'gender' => 'Female',
            'symptoms' => ['Headache', 'Fatigue'],
        ],
        // ... more patients
    ];

    public function show($id)
    {
        $patient = collect($this->patients)->firstWhere('id', (int) $id);

        if (!$patient) {
            abort(404);
        }

        $patientSymptoms = $patient['symptoms'] ?? [];

        return view('patient-profile', [
            'patient' => $patient,
            'patientSymptoms' => $patientSymptoms,
        ]);
    }
}