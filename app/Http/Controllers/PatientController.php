<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Patient;
use Carbon\Carbon;

class PatientController extends Controller
{
    public function show($id)
    {
        $patient = Patient::findOrFail($id);
        $dob = $patient->dob ? Carbon::parse($patient->dob) : null;
        $consultations = Consultation::query()
            ->where('patient_id', $patient->id)
            ->latest('consultation_date')
            ->latest()
            ->get();

        return view('patient-profile', [
            'patient' => [
                'id' => $patient->id,
                'name' => $patient->name,
                'gender' => $patient->gender ?? 'Unknown',
                'age' => $dob ? $dob->age : 0,
                'ic_number' => $patient->ic_number,
                'phonenumber' => $patient->phonenumber,
                'allergies' => $patient->allergies ?? 'None',
                'blood_type' => $patient->blood_type ?? 'Unknown',
                    'dob' => $patient->dob ? Carbon::parse($patient->dob)->format('Y-m-d') : null,
                    'last_visit' => $patient->last_visit ? Carbon::parse($patient->last_visit)->format('Y-m-d') : now()->format('Y-m-d'),
                'height' => $patient->height,
                'weight' => $patient->weight,
            ],
            'consultations' => $consultations->map(function (Consultation $consultation) {
                $consultationDate = $consultation->consultation_date ?? $consultation->created_at ?? now();

                return [
                    'id' => $consultation->id,
                    'date' => Carbon::parse($consultationDate)->format('Y-m-d'),
                    'chief_complaint' => $consultation->chief_complaint,
                    'doctor_notes' => $consultation->doctor_notes,
                    'blood_pressure' => $consultation->blood_pressure,
                    'heart_rate' => $consultation->heart_rate,
                    'temperature' => $consultation->temperature,
                    'type' => 'CONSULTATION',
                ];
            }),
        ]);
    }
}