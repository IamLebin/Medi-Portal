<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Patient;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    private function mapPatient(Patient $patient): array
    {
        $dob = $patient->dob ? Carbon::parse($patient->dob) : null;
        $lastVisit = $patient->last_visit ? Carbon::parse($patient->last_visit) : now();

        return [
            'id' => $patient->id,
            'display_id' => str_pad((string) $patient->id, 4, '0', STR_PAD_LEFT),
            'name' => $patient->name,
            'gender' => $patient->gender ?? 'Unknown',
            'age' => $dob ? $dob->age : 0,
            'ic_number' => $patient->ic_number,
            'phonenumber' => $patient->phonenumber,
            'dob' => $patient->dob ? Carbon::parse($patient->dob)->format('Y-m-d') : null,
            'allergies' => $patient->allergies ?? 'None',
            'blood_type' => $patient->blood_type ?? 'Unknown',
            'last_visit' => $lastVisit->format('Y-m-d'),
            'phone' => $patient->phonenumber,
            'height' => $patient->height,
            'weight' => $patient->weight,
        ];
    }

    private function mapConsultation(Consultation $consultation): array
    {
        $consultation->loadMissing('patient');
        $consultationDate = $consultation->consultation_date ?? $consultation->created_at ?? now();

        return [
            'id' => $consultation->id,
            'patient_id' => $consultation->patient_id,
            'patient_name' => optional($consultation->patient)->name ?? 'Unknown Patient',
            'status' => $consultation->status ?? 'scheduled',
            'date' => Carbon::parse($consultationDate)->format('Y-m-d'),
            'time' => Carbon::parse($consultationDate)->format('H:i'),
            'duration' => $consultation->duration ?? '30 min',
            'chief_complaint' => $consultation->chief_complaint ?? ($consultation->subjective ?? 'General consultation'),
            'doctor_notes' => $consultation->doctor_notes ?? $consultation->raw_transcript ?? '',
            'blood_pressure' => $consultation->blood_pressure,
            'heart_rate' => $consultation->heart_rate,
            'temperature' => $consultation->temperature,
            'symptoms' => $consultation->symptoms ?? '',
            'assessment' => $consultation->assessment ?? '',
            'subjective' => $consultation->subjective ?? '',
            'objective' => $consultation->objective ?? '',
            'plan' => $consultation->plan ?? '',
        ];
    }

    private function patients(): array
    {
        return Patient::query()
            ->orderBy('name')
            ->get()
            ->map(fn (Patient $patient) => $this->mapPatient($patient))
            ->values()
            ->all();
    }

    private function consultations(): array
    {
        return Consultation::with('patient')
            ->latest('consultation_date')
            ->latest()
            ->get()
            ->map(fn (Consultation $consultation) => $this->mapConsultation($consultation))
            ->values()
            ->all();
    }

    public function index()
    {
        $consultations = $this->consultations();
        $patients = $this->patients();

        $totalConsultations = count($consultations);
        $completed = collect($consultations)->filter(fn ($consultation) => strtolower((string) $consultation['status']) === 'completed')->count();
        $completionRate = $totalConsultations ? round(($completed / $totalConsultations) * 100) : 0;
        $today = now()->toDateString();
        $consultationsToday = collect($consultations)->where('date', $today)->count();
        $categories = collect($consultations)
            ->groupBy(fn ($consultation) => $consultation['chief_complaint'] ?: 'Unspecified')
            ->map->count();

        return view('reports', [
            'totalConsultations' => $totalConsultations,
            'completionRate' => $completionRate,
            'consultationsToday' => $consultationsToday,
            'categories' => $categories,
            'patients' => $patients,
            'consultations' => $consultations,
        ]);
    }

    public function exportPdf()
    {
        $consultations = $this->consultations();
        $patients = $this->patients();
        $totalConsultations = count($consultations);
        $completed = collect($consultations)->filter(fn ($consultation) => strtolower((string) $consultation['status']) === 'completed')->count();
        $completionRate = $totalConsultations ? round(($completed / $totalConsultations) * 100) : 0;
        $categories = collect($consultations)
            ->groupBy(fn ($consultation) => $consultation['chief_complaint'] ?: 'Unspecified')
            ->map->count();

        $pdf = Pdf::loadView('reports-pdf', [
            'totalConsultations' => $totalConsultations,
            'completionRate' => $completionRate,
            'categories' => $categories,
            'patients' => $patients,
            'consultations' => $consultations,
        ]);

        return $pdf->download('ehr-report.pdf');
    }

    public function showPatientReport($id)
    {
        $patientModel = Patient::findOrFail($id);
        $patient = $this->mapPatient($patientModel);

        $consultations = Consultation::query()
            ->where('patient_id', $patientModel->id)
            ->latest('consultation_date')
            ->latest()
            ->get();

        $patientSymptoms = $consultations
            ->pluck('symptoms')
            ->filter()
            ->flatMap(fn ($symptoms) => preg_split('/\s*,\s*/', $symptoms))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $aiConditions = $consultations
            ->pluck('assessment')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $latestConsultation = $consultations->first();
        $soap = [
            'subjective' => optional($latestConsultation)->subjective ?? 'N/A',
            'objective' => optional($latestConsultation)->objective ?? 'N/A',
            'assessment' => optional($latestConsultation)->assessment ?? 'N/A',
            'plan' => optional($latestConsultation)->plan ?? 'N/A',
        ];

        return view('patient-report', [
            'patient' => $patient,
            'patientSymptoms' => [$patient['id'] => $patientSymptoms],
            'aiConditions' => [$patient['id'] => $aiConditions],
            'soap' => [$patient['id'] => $soap],
        ]);
    }

    public function patientLog()
    {
        return view('report-patient-log', [
            'patients' => $this->patients(),
        ]);
    }

    public function patientsList()
    {
        return view('patients', [
            'patients' => $this->patients(),
        ]);
    }

    public function showPatientProfile($id)
    {
        $patientModel = Patient::findOrFail($id);
        $patient = $this->mapPatient($patientModel);
        $consultations = Consultation::with('patient')
            ->where('patient_id', $patientModel->id)
            ->latest('consultation_date')
            ->latest()
            ->get()
            ->map(fn (Consultation $consultation) => $this->mapConsultation($consultation));

        return view('patient-profile', [
            'patient' => $patient,
            'consultations' => $consultations,
        ]);
    }
}