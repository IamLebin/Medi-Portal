<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    private function formatConsultation(Consultation $consultation): array
    {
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
            'transcript' => $consultation->raw_transcript ?? '',
            'chief_complaint' => $consultation->chief_complaint ?? '',
            'doctor_notes' => $consultation->doctor_notes ?? '',
            'symptoms' => $consultation->symptoms ?? '',
            'blood_pressure' => $consultation->blood_pressure ?? '',
            'heart_rate' => $consultation->heart_rate ?? '',
            'temperature' => $consultation->temperature ?? '',
            'soap_notes' => [
                'subjective' => $consultation->subjective ?? '',
                'objective' => $consultation->objective ?? '',
                'assessment' => $consultation->assessment ?? '',
                'plan' => $consultation->plan ?? '',
            ],
        ];
    }

    private function buildConsultationViewModel(Consultation $consultation): Consultation
    {
        $consultation->loadMissing('patient');
        $consultation->consultation_date = $consultation->consultation_date ?? $consultation->created_at ?? now();
        $consultation->duration = $consultation->duration ?? '30 min';
        $consultation->status = $consultation->status ?? 'Completed';
        $consultation->chief_complaint = $consultation->chief_complaint ?? 'General consultation';
        $consultation->soap_subjective = $consultation->subjective;
        $consultation->soap_objective = $consultation->objective;
        $consultation->soap_assessment = $consultation->assessment;
        $consultation->soap_plan = $consultation->plan;
        $consultation->doctor_notes = $consultation->doctor_notes ?? '';
        $consultation->transcript = $consultation->raw_transcript ?? '';
        $consultation->symptoms = $consultation->symptoms ?? '';

        if ($consultation->patient) {
            $consultation->patient->date_of_birth = $consultation->patient->dob;
            $consultation->patient->contact_number = $consultation->patient->phonenumber;
        }

        return $consultation;
    }

    public function index()
    {
        $consultations = Consultation::with('patient')
            ->latest('consultation_date')
            ->latest()
            ->get()
            ->map(fn (Consultation $consultation) => $this->formatConsultation($consultation))
            ->values();

        return response()->json($consultations);
    }

    public function create(Request $request)
    {
        $patients = Patient::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Patient $patient) => [
                'id' => $patient->id,
                'name' => $patient->name,
            ])
            ->values()
            ->all();

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($patients);
        }

        return view('new-consultation', ['patients' => $patients]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'notes' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'duration' => 'nullable|string',
            'doctor_notes' => 'nullable|string',
            'chief_complaint' => 'nullable|string',
            'symptoms' => 'nullable|string',
            'blood_pressure' => 'nullable|string',
            'heart_rate' => 'nullable|string',
            'temperature' => 'nullable|string',
            'subjective' => 'nullable|string',
            'objective' => 'nullable|string',
            'assessment' => 'nullable|string',
            'plan' => 'nullable|string',
            'transcript' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $consultation = Consultation::create([
            'patient_id' => $validated['patient_id'],
            'raw_transcript' => $validated['transcript'] ?? ($validated['notes'] ?? null),
            'subjective' => $validated['subjective'] ?? null,
            'objective' => $validated['objective'] ?? null,
            'assessment' => $validated['assessment'] ?? ($validated['diagnosis'] ?? null),
            'plan' => $validated['plan'] ?? ($validated['treatment'] ?? null),
            'doctor_notes' => $validated['doctor_notes'] ?? ($validated['notes'] ?? null),
            'chief_complaint' => $validated['chief_complaint'] ?? null,
            'symptoms' => $validated['symptoms'] ?? null,
            'blood_pressure' => $validated['blood_pressure'] ?? null,
            'heart_rate' => $validated['heart_rate'] ?? null,
            'temperature' => $validated['temperature'] ?? null,
            'status' => $validated['status'] ?? 'scheduled',
            'duration' => $validated['duration'] ?? '30 min',
            'consultation_date' => now(),
        ]);

        $consultation->load('patient');

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($this->formatConsultation($consultation), 201);
        }

        return redirect()->route('consultations.show', $consultation->id)->with('success', 'Consultation saved.');
    }

    public function show(Request $request, $id)
    {
        $consultation = Consultation::with('patient')->findOrFail($id);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($this->formatConsultation($consultation));
        }

        return view('consultation-detail', [
            'consultation' => $this->buildConsultationViewModel($consultation),
            'isEditing' => false,
            'editData' => [],
        ]);
    }

    public function edit($id)
    {
        $consultation = Consultation::with('patient')->findOrFail($id);
        $data = $this->formatConsultation($consultation);

        return view('consultation-detail', [
            'consultation' => $this->buildConsultationViewModel($consultation),
            'isEditing' => true,
            'editData' => [
                'date' => $data['date'],
                'time' => $data['time'],
                'status' => $data['status'],
                'chief_complaint' => $data['chief_complaint'],
                'blood_pressure' => $data['blood_pressure'],
                'heart_rate' => $data['heart_rate'],
                'temperature' => $data['temperature'],
                'soap_subjective' => data_get($data, 'soap_notes.subjective', ''),
                'soap_objective' => data_get($data, 'soap_notes.objective', ''),
                'soap_assessment' => data_get($data, 'soap_notes.assessment', ''),
                'soap_plan' => data_get($data, 'soap_notes.plan', ''),
                'doctor_notes' => $data['doctor_notes'],
                'transcript' => $data['transcript'],
                'symptoms' => $data['symptoms'],
            ],
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'date' => 'nullable|date',
            'time' => 'nullable|date_format:H:i',
            'status' => 'nullable|string',
            'notes' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'transcript' => 'nullable|string',
            'soap_notes' => 'nullable|array',
            'chief_complaint' => 'nullable|string',
            'doctor_notes' => 'nullable|string',
            'symptoms' => 'nullable|string',
            'blood_pressure' => 'nullable|string',
            'heart_rate' => 'nullable|string',
            'temperature' => 'nullable|string',
            'soap_subjective' => 'nullable|string',
            'soap_objective' => 'nullable|string',
            'soap_assessment' => 'nullable|string',
            'soap_plan' => 'nullable|string',
        ]);

        $consultation = Consultation::with('patient')->findOrFail($id);
        $soapNotes = $validated['soap_notes'] ?? [];

        $consultationDate = $consultation->consultation_date ?? $consultation->created_at ?? now();
        if (! empty($validated['date']) || ! empty($validated['time'])) {
            $datePart = $validated['date'] ?? Carbon::parse($consultationDate)->format('Y-m-d');
            $timePart = $validated['time'] ?? Carbon::parse($consultationDate)->format('H:i');
            $consultationDate = Carbon::createFromFormat('Y-m-d H:i', $datePart . ' ' . $timePart);
        }

        $consultation->update([
            'consultation_date' => $consultationDate,
            'status' => $validated['status'] ?? $consultation->status,
            'doctor_notes' => $validated['doctor_notes'] ?? $validated['notes'] ?? $consultation->doctor_notes,
            'raw_transcript' => $validated['transcript'] ?? $consultation->raw_transcript,
            'assessment' => $validated['soap_assessment'] ?? ($soapNotes['assessment'] ?? $validated['diagnosis'] ?? $consultation->assessment),
            'plan' => $validated['soap_plan'] ?? ($soapNotes['plan'] ?? $validated['treatment'] ?? $consultation->plan),
            'subjective' => $validated['soap_subjective'] ?? ($soapNotes['subjective'] ?? $consultation->subjective),
            'objective' => $validated['soap_objective'] ?? ($soapNotes['objective'] ?? $consultation->objective),
            'chief_complaint' => $validated['chief_complaint'] ?? $consultation->chief_complaint,
            'symptoms' => $validated['symptoms'] ?? $consultation->symptoms,
            'blood_pressure' => $validated['blood_pressure'] ?? $consultation->blood_pressure,
            'heart_rate' => $validated['heart_rate'] ?? $consultation->heart_rate,
            'temperature' => $validated['temperature'] ?? $consultation->temperature,
        ]);

        $consultation->refresh()->load('patient');

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($this->formatConsultation($consultation));
        }

        return redirect()->route('consultations.show', $consultation->id)->with('success', 'Consultation updated.');
    }

    public function destroy($id)
    {
        $consultation = Consultation::findOrFail($id);
        $consultation->delete();

        return response()->json(['message' => 'Consultation deleted successfully']);
    }
}