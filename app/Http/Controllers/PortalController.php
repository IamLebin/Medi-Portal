<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PortalController extends Controller
{
    public function dashboard()
    {
        $consultations = $this->consultationCards();

        return view('dashboard', compact('consultations'));
    }

    public function consultations()
    {
        $consultations = $this->consultationCards();

        return view('consultations', compact('consultations'));
    }

    public function createConsultation()
    {
        $patients = Patient::query()
            ->latest()
            ->get()
            ->map(function (Patient $patient) {
                return [
                    'id' => $patient->id,
                    'name' => $patient->name,
                ];
            })
            ->values()
            ->all();

        return view('new-consultation', compact('patients'));
    }

    public function storeConsultation(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_notes' => 'nullable|string',
            'subjective' => 'nullable|string',
            'objective' => 'nullable|string',
            'assessment' => 'nullable|string',
            'plan' => 'nullable|string',
        ]);

        Consultation::create([
            'patient_id' => $validated['patient_id'],
            'raw_transcript' => $validated['doctor_notes'] ?? null,
            'subjective' => $validated['subjective'] ?? null,
            'objective' => $validated['objective'] ?? null,
            'assessment' => $validated['assessment'] ?? null,
            'plan' => $validated['plan'] ?? null,
        ]);

        return redirect()->route('consultations.index')->with('success', 'Consultation saved.');
    }

    public function showConsultation($id)
    {
        $consultation = $this->buildConsultationForView($id);

        return view('consultation-detail', [
            'consultation' => $consultation,
            'isEditing' => false,
            'editData' => [],
        ]);
    }

    public function editConsultation($id)
    {
        $consultation = $this->buildConsultationForView($id);

        $editData = [
            'date' => optional($consultation->consultation_date)->format('Y-m-d'),
            'time' => optional($consultation->consultation_date)->format('H:i'),
            'status' => $consultation->status,
            'chief_complaint' => $consultation->chief_complaint,
            'blood_pressure' => $consultation->blood_pressure,
            'heart_rate' => $consultation->heart_rate,
            'temperature' => $consultation->temperature,
            'soap_subjective' => $consultation->soap_subjective,
            'soap_objective' => $consultation->soap_objective,
            'soap_assessment' => $consultation->soap_assessment,
            'soap_plan' => $consultation->soap_plan,
        ];

        return view('consultation-detail', [
            'consultation' => $consultation,
            'isEditing' => true,
            'editData' => $editData,
        ]);
    }

    public function updateConsultation(Request $request, $id)
    {
        $consultation = Consultation::with('patient')->findOrFail($id);

        $validated = $request->validate([
            'chief_complaint' => 'nullable|string',
            'soap_subjective' => 'nullable|string',
            'soap_objective' => 'nullable|string',
            'soap_assessment' => 'nullable|string',
            'soap_plan' => 'nullable|string',
        ]);

        $consultation->update([
            'subjective' => $validated['soap_subjective'] ?? $validated['chief_complaint'] ?? $consultation->subjective,
            'objective' => $validated['soap_objective'] ?? $consultation->objective,
            'assessment' => $validated['soap_assessment'] ?? $consultation->assessment,
            'plan' => $validated['soap_plan'] ?? $consultation->plan,
        ]);

        return redirect()->route('consultations.show', $consultation->id)->with('success', 'Consultation updated.');
    }

    public function reports()
    {
        return view('reports');
    }

    public function settings()
    {
        return view('settings');
    }

    private function consultationCards(): Collection
    {
        return Consultation::with('patient')
            ->latest()
            ->get()
            ->map(function (Consultation $consultation, int $index) {
                return [
                    'id' => $consultation->id,
                    'patient_name' => optional($consultation->patient)->name ?? 'Unknown Patient',
                    'status' => $index % 3 === 0 ? 'Urgent' : ($index % 2 === 0 ? 'Ready for Review' : 'completed'),
                    'date' => optional($consultation->created_at)->format('Y-m-d') ?? now()->format('Y-m-d'),
                    'time' => optional($consultation->created_at)->format('H:i') ?? '09:00',
                    'duration' => '30 min',
                    'notes' => $consultation->raw_transcript ?? '',
                    'diagnosis' => $consultation->assessment ?? '',
                    'treatment' => $consultation->plan ?? '',
                ];
            })
            ->values();
    }

    private function buildConsultationForView($id): Consultation
    {
        $consultation = Consultation::with('patient')->findOrFail($id);

        $consultation->consultation_date = $consultation->created_at ?? now();
        $consultation->duration = '30 min';
        $consultation->status = 'Completed';
        $consultation->chief_complaint = $consultation->subjective ?? 'General consultation';
        $consultation->blood_pressure = null;
        $consultation->heart_rate = null;
        $consultation->temperature = null;
        $consultation->soap_subjective = $consultation->subjective;
        $consultation->soap_objective = $consultation->objective;
        $consultation->soap_assessment = $consultation->assessment;
        $consultation->soap_plan = $consultation->plan;

        if ($consultation->patient) {
            $consultation->patient->date_of_birth = $consultation->patient->dob;
            $consultation->patient->contact_number = $consultation->patient->phonenumber;
            $consultation->patient->height = null;
            $consultation->patient->weight = null;
        }

        return $consultation;
    }
}
