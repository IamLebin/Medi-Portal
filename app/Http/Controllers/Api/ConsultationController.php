<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Mock data for consultations
        $consultations = [
            [
                'id' => 1,
                'patient_name' => 'Sarah Johnson',
                'status' => 'completed',
                'date' => '2024-01-15',
                'time' => '09:00',
                'duration' => '30 min',
                'notes' => 'Regular checkup - patient reports feeling well',
                'diagnosis' => 'Healthy',
                'treatment' => 'Continue current medication'
            ],
            [
                'id' => 2,
                'patient_name' => 'Robert Miller',
                'status' => 'in-progress',
                'date' => '2024-01-15',
                'time' => '10:30',
                'duration' => '45 min',
                'notes' => 'Follow-up for hypertension',
                'diagnosis' => 'Hypertension - controlled',
                'treatment' => 'Adjust medication dosage'
            ],
            [
                'id' => 3,
                'patient_name' => 'Elena Rodriguez',
                'status' => 'scheduled',
                'date' => '2024-01-15',
                'time' => '14:00',
                'duration' => '30 min',
                'notes' => 'Annual physical examination',
                'diagnosis' => '',
                'treatment' => ''
            ],
            [
                'id' => 4,
                'patient_name' => 'Marcus Chen',
                'status' => 'scheduled',
                'date' => '2024-01-16',
                'time' => '11:00',
                'duration' => '30 min',
                'notes' => 'Diabetes follow-up',
                'diagnosis' => '',
                'treatment' => ''
            ]
        ];

        return response()->json($consultations);
    }

    /**
<<<<<<< Updated upstream
=======
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Mock data for patient picker on the new consultation page.
        $patients = [
            ['id' => 1, 'name' => 'Sarah Johnson'],
            ['id' => 2, 'name' => 'Robert Miller'],
            ['id' => 3, 'name' => 'Elena Rodriguez'],
            ['id' => 4, 'name' => 'Marcus Chen'],
        ];

        return response()->view('new-consultation', [
            'patients' => $patients,
        ]);
    }

    /**
>>>>>>> Stashed changes
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|integer',
            'notes' => 'required|string',
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'duration' => 'nullable|string',
        ]);

        // Mock response for creating a consultation
        $consultation = [
            'id' => rand(1000, 9999),
            'patient_name' => 'Patient Name', // This would be looked up from patient_id
            'status' => 'scheduled',
            'date' => now()->format('Y-m-d'),
            'time' => now()->format('H:i'),
            'duration' => $validated['duration'] ?? '30 min',
            'notes' => $validated['notes'],
            'diagnosis' => $validated['diagnosis'] ?? '',
            'treatment' => $validated['treatment'] ?? ''
        ];

        return response()->json($consultation, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // Mock data for a specific consultation
        $consultations = [
            1 => [
                'id' => 1,
                'patient_name' => 'Sarah Johnson',
                'status' => 'completed',
                'date' => '2024-01-15',
                'time' => '09:00',
                'duration' => '30 min',
                'notes' => 'Regular checkup - patient reports feeling well',
                'diagnosis' => 'Healthy',
                'treatment' => 'Continue current medication',
                'transcript' => 'Doctor: Good morning Sarah, how are you feeling today? Patient: I\'m doing well, doctor. No major complaints.',
                'soap_notes' => [
                    'subjective' => 'Patient reports feeling well, no new symptoms',
                    'objective' => 'BP: 120/80, HR: 72, Temp: 98.6°F',
                    'assessment' => 'Patient is in good health',
                    'plan' => 'Continue current medications, schedule next checkup in 6 months'
                ]
            ],
            2 => [
                'id' => 2,
                'patient_name' => 'Robert Miller',
                'status' => 'in-progress',
                'date' => '2024-01-15',
                'time' => '10:30',
                'duration' => '45 min',
                'notes' => 'Follow-up for hypertension',
                'diagnosis' => 'Hypertension - controlled',
                'treatment' => 'Adjust medication dosage',
                'transcript' => '',
                'soap_notes' => [
                    'subjective' => '',
                    'objective' => '',
                    'assessment' => '',
                    'plan' => ''
                ]
            ]
        ];

        if (!isset($consultations[$id])) {
            return response()->json(['message' => 'Consultation not found'], 404);
        }

        return response()->json($consultations[$id]);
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
            'status' => 'nullable|string',
            'notes' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'transcript' => 'nullable|string',
            'soap_notes' => 'nullable|array',
        ]);

        // Mock update response
        $consultation = [
            'id' => (int) $id,
            'patient_name' => 'Patient Name',
            'status' => $validated['status'] ?? 'completed',
            'date' => now()->format('Y-m-d'),
            'time' => now()->format('H:i'),
            'duration' => '30 min',
            'notes' => $validated['notes'] ?? '',
            'diagnosis' => $validated['diagnosis'] ?? '',
            'treatment' => $validated['treatment'] ?? '',
            'transcript' => $validated['transcript'] ?? '',
            'soap_notes' => $validated['soap_notes'] ?? [
                'subjective' => '',
                'objective' => '',
                'assessment' => '',
                'plan' => ''
            ]
        ];

        return response()->json($consultation);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return response()->json(['message' => 'Consultation deleted successfully']);
    }
}
