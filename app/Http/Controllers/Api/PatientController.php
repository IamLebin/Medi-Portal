<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    private function formatPatient(Patient $patient): array
    {
        $dob = $patient->dob ? Carbon::parse($patient->dob) : null;
        $lastVisit = $patient->last_visit ? Carbon::parse($patient->last_visit) : now();

        return [
            'id' => $patient->id,
            'name' => $patient->name,
            'dob' => $dob ? $dob->format('Y-m-d') : null,
            'gender' => $patient->gender ?? 'Unknown',
            'allergies' => $patient->allergies ?? 'None',
            'contact' => $patient->phonenumber,
            'phone' => $patient->phonenumber,
            'height' => $patient->height,
            'weight' => $patient->weight,
            'created_at' => optional($patient->created_at)->format('Y-m-d'),
            'photo' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=150&h=150&fit=crop&crop=face',
            'status' => 'Active',
            'age' => $dob ? $dob->age : null,
            'address' => '',
            'emergency_contact' => '',
            'medical_history' => '',
            'current_medications' => '',
            'last_visit' => $lastVisit->format('Y-m-d'),
            'next_appointment' => $lastVisit->copy()->addMonth()->format('Y-m-d'),
            'blood_type' => $patient->blood_type ?? 'Unknown',
        ];
    }

    public function index()
    {
        $patients = Patient::query()
            ->latest()
            ->get()
            ->map(fn (Patient $patient) => $this->formatPatient($patient))
            ->values();

        return response()->json($patients);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'nullable|date',
            'gender' => 'required|string|max:50',
            'contact' => 'required|string|max:255',
            'ic_number' => 'nullable|string|max:20',
            'allergies' => 'nullable|string',
            'height' => 'nullable|string|max:50',
            'weight' => 'nullable|string|max:50',
            'blood_type' => 'nullable|string|max:20',
            'last_visit' => 'nullable|date',
        ]);

        $patient = Patient::create([
            'name' => $validated['name'],
            'dob' => $validated['dob'] ?? null,
            'gender' => $validated['gender'],
            'phonenumber' => $validated['contact'],
            'ic_number' => $validated['ic_number'] ?? null,
            'allergies' => $validated['allergies'] ?? null,
            'height' => $validated['height'] ?? null,
            'weight' => $validated['weight'] ?? null,
            'blood_type' => $validated['blood_type'] ?? null,
            'last_visit' => $validated['last_visit'] ?? now()->toDateString(),
        ]);

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($this->formatPatient($patient), 201);
        }

        return redirect()->back()->with('success', 'Patient added successfully.');
    }

    public function show($id)
    {
        $patient = Patient::findOrFail($id);

        return response()->json($this->formatPatient($patient));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:255',
            'ic_number' => 'nullable|string|max:20',
            'allergies' => 'nullable|string',
            'height' => 'nullable|string|max:50',
            'weight' => 'nullable|string|max:50',
            'gender' => 'nullable|string|max:50',
            'dob' => 'nullable|date',
            'blood_type' => 'nullable|string|max:20',
            'last_visit' => 'nullable|date',
        ]);

        $patient = Patient::findOrFail($id);
        $patient->update([
            'name' => $validated['name'] ?? $patient->name,
            'phonenumber' => $validated['contact'] ?? $patient->phonenumber,
            'ic_number' => array_key_exists('ic_number', $validated) ? $validated['ic_number'] : $patient->ic_number,
            'allergies' => $validated['allergies'] ?? $patient->allergies,
            'height' => $validated['height'] ?? $patient->height,
            'weight' => $validated['weight'] ?? $patient->weight,
            'gender' => $validated['gender'] ?? $patient->gender,
            'dob' => $validated['dob'] ?? $patient->dob,
            'blood_type' => $validated['blood_type'] ?? $patient->blood_type,
            'last_visit' => $validated['last_visit'] ?? $patient->last_visit,
        ]);

        $patient->refresh();

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($this->formatPatient($patient));
        }

        return redirect()->route('patients.show', $patient->id)->with('success', 'Patient updated successfully.');
    }

    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return response()->json(['message' => 'Patient deleted successfully']);
    }
}