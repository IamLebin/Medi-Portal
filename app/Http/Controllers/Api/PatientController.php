<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
<<<<<<< Updated upstream
=======
use App\Models\Patient;
>>>>>>> Stashed changes
use Illuminate\Http\Request;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
<<<<<<< Updated upstream
        // Mock data for patients
        $patients = [
            [
                'id' => 1022,
                'name' => 'Sarah Johnson',
                'dob' => '1995-03-15',
                'gender' => 'Female',
                'allergies' => 'Penicillin',
                'contact' => '+1 (555) 234-5678',
                'height' => '5\'6"',
                'weight' => '140 lbs',
                'created_at' => '2023-12-01',
                'photo' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=150&h=150&fit=crop&crop=face',
                'status' => 'Active',
                'age' => 29,
                'address' => '123 Main St, Anytown, USA',
                'emergency_contact' => 'John Johnson (+1 555-234-5679)',
                'medical_history' => 'Hypertension, Diabetes Type 2',
                'current_medications' => 'Lisinopril 10mg daily, Metformin 500mg twice daily',
                'last_visit' => '2024-01-10',
                'next_appointment' => '2024-02-10'
            ],
            [
                'id' => 5502,
                'name' => 'Robert Miller',
                'dob' => '1975-08-22',
                'gender' => 'Male',
                'allergies' => 'None',
                'contact' => '+1 (555) 901-2345',
                'height' => '5\'10"',
                'weight' => '180 lbs',
                'created_at' => '2023-11-15',
                'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&h=150&fit=crop&crop=face',
                'status' => 'Active',
                'age' => 48,
                'address' => '456 Oak Ave, Somewhere, USA',
                'emergency_contact' => 'Mary Miller (+1 555-901-2346)',
                'medical_history' => 'Hypertension',
                'current_medications' => 'Amlodipine 5mg daily',
                'last_visit' => '2024-01-08',
                'next_appointment' => '2024-02-08'
            ],
            [
                'id' => 5503,
                'name' => 'Elena Rodriguez',
                'dob' => '1988-12-03',
                'gender' => 'Female',
                'allergies' => 'Sulfa drugs, Shellfish',
                'contact' => '+1 (555) 345-6789',
                'height' => '5\'4"',
                'weight' => '125 lbs',
                'created_at' => '2023-10-20',
                'photo' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150&h=150&fit=crop&crop=face',
                'status' => 'Active',
                'age' => 35,
                'address' => '789 Pine St, Elsewhere, USA',
                'emergency_contact' => 'Carlos Rodriguez (+1 555-345-6790)',
                'medical_history' => 'Asthma, Seasonal allergies',
                'current_medications' => 'Albuterol inhaler as needed, Loratadine 10mg daily',
                'last_visit' => '2024-01-05',
                'next_appointment' => '2024-02-05'
            ],
            [
                'id' => 5504,
                'name' => 'Marcus Chen',
                'dob' => '1992-06-18',
                'gender' => 'Male',
                'allergies' => 'Penicillin',
                'contact' => '+1 (555) 789-0123',
                'height' => '5\'8"',
                'weight' => '160 lbs',
                'created_at' => '2023-09-10',
                'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150&h=150&fit=crop&crop=face',
                'status' => 'Active',
                'age' => 31,
                'address' => '321 Elm St, Nowhere, USA',
                'emergency_contact' => 'Lisa Chen (+1 555-789-0124)',
                'medical_history' => 'None',
                'current_medications' => 'None',
                'last_visit' => '2023-12-20',
                'next_appointment' => '2024-01-20'
            ]
        ];

        return response()->json($patients);
=======
        return response()->json(Patient::latest()->get());
>>>>>>> Stashed changes
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'dob' => 'required|date',
            'gender' => 'required|string',
<<<<<<< Updated upstream
            'contact' => 'required|string',
            'allergies' => 'nullable|string',
            'height' => 'nullable|string',
            'weight' => 'nullable|string',
        ]);

        // Mock response for creating a patient
        $patient = [
            'id' => rand(1000, 9999),
            'name' => $validated['name'],
            'dob' => $validated['dob'],
            'gender' => $validated['gender'],
            'allergies' => $validated['allergies'] ?? 'None',
            'contact' => $validated['contact'],
            'height' => $validated['height'] ?? '',
            'weight' => $validated['weight'] ?? '',
            'created_at' => now()->format('Y-m-d'),
            'photo' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=150&h=150&fit=crop&crop=face',
            'status' => 'Active',
            'age' => now()->diffInYears(\Carbon\Carbon::parse($validated['dob'])),
            'address' => '',
            'emergency_contact' => '',
            'medical_history' => '',
            'current_medications' => '',
            'last_visit' => now()->format('Y-m-d'),
            'next_appointment' => now()->addMonths(1)->format('Y-m-d')
        ];
=======
            'contact' => 'nullable|string',
            'phonenumber' => 'nullable|string',
            'allergies' => 'nullable|string',
            'ic_number' => 'nullable|string|unique:patients,ic_number',
            'patient_id' => 'nullable|string|unique:patients,patient_id',
        ]);

        if (!isset($validated['phonenumber']) && isset($validated['contact'])) {
            $validated['phonenumber'] = $validated['contact'];
        }

        unset($validated['contact']);

        $validated['ic_number'] = $validated['ic_number'] ?? ('AUTO-' . now()->format('ymdHis') . '-' . random_int(100, 999));
        $validated['patient_id'] = $validated['patient_id'] ?? ('#PX-' . str_pad((Patient::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT));

        $patient = Patient::create($validated);
>>>>>>> Stashed changes

        return response()->json($patient, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
<<<<<<< Updated upstream
        // Mock data for specific patients
        $patients = [
            1022 => [
                'id' => 1022,
                'name' => 'Sarah Johnson',
                'dob' => '1995-03-15',
                'gender' => 'Female',
                'allergies' => 'Penicillin',
                'contact' => '+1 (555) 234-5678',
                'height' => '5\'6"',
                'weight' => '140 lbs',
                'created_at' => '2023-12-01',
                'photo' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=150&h=150&fit=crop&crop=face',
                'status' => 'Active',
                'age' => 29,
                'address' => '123 Main St, Anytown, USA',
                'emergency_contact' => 'John Johnson (+1 555-234-5679)',
                'medical_history' => 'Hypertension, Diabetes Type 2',
                'current_medications' => 'Lisinopril 10mg daily, Metformin 500mg twice daily',
                'last_visit' => '2024-01-10',
                'next_appointment' => '2024-02-10'
            ],
            5502 => [
                'id' => 5502,
                'name' => 'Robert Miller',
                'dob' => '1975-08-22',
                'gender' => 'Male',
                'allergies' => 'None',
                'contact' => '+1 (555) 901-2345',
                'height' => '5\'10"',
                'weight' => '180 lbs',
                'created_at' => '2023-11-15',
                'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&h=150&fit=crop&crop=face',
                'status' => 'Active',
                'age' => 48,
                'address' => '456 Oak Ave, Somewhere, USA',
                'emergency_contact' => 'Mary Miller (+1 555-901-2346)',
                'medical_history' => 'Hypertension',
                'current_medications' => 'Amlodipine 5mg daily',
                'last_visit' => '2024-01-08',
                'next_appointment' => '2024-02-08'
            ]
        ];

        if (!isset($patients[$id])) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        return response()->json($patients[$id]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'nullable|string',
            'contact' => 'nullable|string',
            'allergies' => 'nullable|string',
            'height' => 'nullable|string',
            'weight' => 'nullable|string',
            'address' => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'medical_history' => 'nullable|string',
            'current_medications' => 'nullable|string',
        ]);

        // Mock update response
        $patient = [
            'id' => (int) $id,
            'name' => $validated['name'] ?? 'Patient Name',
            'dob' => '1990-01-01',
            'gender' => 'Unknown',
            'allergies' => $validated['allergies'] ?? 'None',
            'contact' => $validated['contact'] ?? '',
            'height' => $validated['height'] ?? '',
            'weight' => $validated['weight'] ?? '',
            'created_at' => '2023-01-01',
            'photo' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=150&h=150&fit=crop&crop=face',
            'status' => 'Active',
            'age' => 34,
            'address' => $validated['address'] ?? '',
            'emergency_contact' => $validated['emergency_contact'] ?? '',
            'medical_history' => $validated['medical_history'] ?? '',
            'current_medications' => $validated['current_medications'] ?? '',
            'last_visit' => now()->format('Y-m-d'),
            'next_appointment' => now()->addMonths(1)->format('Y-m-d')
        ];

=======
        $patient = Patient::find($id);

        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

>>>>>>> Stashed changes
        return response()->json($patient);
    }

    /**
<<<<<<< Updated upstream
=======
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $patient = Patient::find($id);

        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'nullable|string',
            'dob' => 'nullable|date',
            'gender' => 'nullable|string',
            'contact' => 'nullable|string',
            'phonenumber' => 'nullable|string',
            'allergies' => 'nullable|string',
            'ic_number' => 'nullable|string|unique:patients,ic_number,' . $patient->id,
            'patient_id' => 'nullable|string|unique:patients,patient_id,' . $patient->id,
        ]);

        if (!isset($validated['phonenumber']) && isset($validated['contact'])) {
            $validated['phonenumber'] = $validated['contact'];
        }

        unset($validated['contact']);

        $patient->update($validated);

        return response()->json($patient);
    }

    /**
>>>>>>> Stashed changes
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
<<<<<<< Updated upstream
=======
        $patient = Patient::find($id);

        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        $patient->delete();

>>>>>>> Stashed changes
        return response()->json(['message' => 'Patient deleted successfully']);
    }
}
