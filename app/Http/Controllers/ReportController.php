<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    protected $consultations = [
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

    public function index()
    {
        $totalConsultations = count($this->consultations);

        $completed = collect($this->consultations)->where('status', 'completed')->count();

        $completionRate = $totalConsultations > 0
            ? round(($completed / $totalConsultations) * 100)
            : 0;

        $categories = collect($this->consultations)
            ->groupBy('chief_complaint')
            ->map->count();

        return view('reports', [
            'totalConsultations' => $totalConsultations,
            'completionRate' => $completionRate,
            'categories' => $categories,
            'consultations' => $this->consultations,
        ]);
    }

    public function exportPdf()
    {
        $totalConsultations = count($this->consultations);

        $completed = collect($this->consultations)->where('status', 'completed')->count();

        $completionRate = $totalConsultations > 0
            ? round(($completed / $totalConsultations) * 100)
            : 0;

        $categories = collect($this->consultations)
            ->groupBy('chief_complaint')
            ->map->count();

        $pdf = Pdf::loadView('reports-pdf', [
            'totalConsultations' => $totalConsultations,
            'completionRate' => $completionRate,
            'categories' => $categories,
            'consultations' => $this->consultations,
        ]);

        return $pdf->download('ehr-report.pdf');
    }
}