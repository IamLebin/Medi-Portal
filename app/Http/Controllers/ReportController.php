<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    protected $patients = [
        [
            'id' => 1022,
            'name' => 'Sarah Johnson',
            'gender' => 'Female',
            'age' => 29,
            'allergies' => 'Penicillin',
            'blood_type' => 'A+',
            'last_visit' => '2024-01-10',
        ],
        [
            'id' => 5502,
            'name' => 'Robert Miller',
            'gender' => 'Male',
            'age' => 48,
            'allergies' => 'None',
            'blood_type' => 'O+',
            'last_visit' => '2024-01-08',
        ],
        [
            'id' => 5503,
            'name' => 'Elena Rodriguez',
            'gender' => 'Female',
            'age' => 35,
            'allergies' => 'Sulfa drugs',
            'blood_type' => 'B+',
            'last_visit' => '2024-01-05',
        ],
    ];

    protected $consultations = [
        [
            'id' => 1,
            'patient_name' => 'Sarah Johnson',
            'status' => 'completed',
            'date' => '2024-01-15',
            'time' => '09:00',
            'duration' => '30 min',
            'chief_complaint' => 'Hypertension',
            'doctor_notes' => 'Patient condition stable.',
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
            'chief_complaint' => 'BP spikes',
            'doctor_notes' => 'Adjusted dosage and advised logs.',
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
            'doctor_notes' => 'Respiratory symptoms improved.',
            'blood_pressure' => '126/82',
            'heart_rate' => '82',
            'temperature' => '37.2',
        ],
    ];

    protected $patientSymptoms = [
        1022 => ['Headache', 'Dizziness'],
        5502 => ['High BP', 'Fatigue'],
        5503 => ['Shortness of breath', 'Cough'],
    ];

    protected $aiConditions = [
        1022 => ['Hypertension', 'Stress'],
        5502 => ['Hypertension', 'Diabetes'],
        5503 => ['Asthma', 'Allergy'],
    ];

    protected $soap = [
        1022 => [
            'subjective' => 'Patient reports occasional headaches.',
            'objective' => 'BP: 118/76, HR: 72',
            'assessment' => 'Hypertension stable.',
            'plan' => 'Continue meds, monitor daily.',
        ],
        5502 => [
            'subjective' => 'Patient feels fatigued.',
            'objective' => 'BP: 142/88, HR: 78',
            'assessment' => 'BP spikes noted.',
            'plan' => 'Adjust meds, daily BP logs.',
        ],
        5503 => [
            'subjective' => 'Patient reports shortness of breath.',
            'objective' => 'BP: 126/82, HR: 82',
            'assessment' => 'Respiratory symptoms improved.',
            'plan' => 'Monitor, follow-up in 1 month.',
        ],
    ];

    public function index()
    {
        $totalConsultations = count($this->consultations);
        $completed = collect($this->consultations)->where('status', 'completed')->count();
        $completionRate = $totalConsultations ? round(($completed / $totalConsultations) * 100) : 0;
        $today = date('Y-m-d');
        $consultationsToday = collect($this->consultations)
        ->where('date', $today)
        ->count();

        $categories = collect($this->consultations)->groupBy('chief_complaint')->map->count();

        return view('reports', [
            'totalConsultations' => $totalConsultations,
            'completionRate' => $completionRate,
            'consultationsToday' => $consultationsToday,
            'categories' => $categories,
            'patients' => $this->patients,
            'consultations' => $this->consultations,
        ]);
    }

    public function exportPdf()
    {
        $totalConsultations = count($this->consultations);
        $completed = collect($this->consultations)->where('status', 'completed')->count();
        $completionRate = $totalConsultations ? round(($completed / $totalConsultations) * 100) : 0;
        $categories = collect($this->consultations)->groupBy('chief_complaint')->map->count();

        $pdf = Pdf::loadView('reports-pdf', [
            'totalConsultations' => $totalConsultations,
            'completionRate' => $completionRate,
            'categories' => $categories,
            'patients' => $this->patients,
            'consultations' => $this->consultations,
        ]);

        return $pdf->download('ehr-report.pdf');
    }

    public function showPatientReport($id)
    {
        $patient = collect($this->patients)->firstWhere('id', (int)$id);
        if (!$patient) abort(404);

        return view('reports.patient-report', [
            'patient' => $patient,
            'patientSymptoms' => $this->patientSymptoms,
            'aiConditions' => $this->aiConditions,
            'soap' => $this->soap,
        ]);
    }

    public function patientLog()
{
    return view('report-patient-log', [
        'patients' => $this->patients
    ]);
}

    public function patientsList()
    {
        return view('patients', ['patients' => $this->patients]);
    }

    public function showPatientProfile($id)
    {
        $patient = collect($this->patients)->firstWhere('id', (int)$id);
        if (!$patient) abort(404);

        $consultations = collect($this->consultations)->filter(fn($c) => $c['patient_name'] === $patient['name']);

        return view('patient-profile', [
            'patient' => $patient,
            'consultations' => $consultations,
        ]);
    }
}