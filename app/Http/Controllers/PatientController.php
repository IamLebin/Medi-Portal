<?php

namespace App\Http\Controllers;

<<<<<<< HEAD

use App\Models\Patient;
=======
>>>>>>> origin/master
use Illuminate\Http\Request;

class PatientController extends Controller
{
<<<<<<< HEAD
    // Show all patients in directory
    public function index()
    {
        $search = request('search');

        $patients = Patient::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('patient_id', 'like', "%{$search}%")
                    ->orWhere('phonenumber', 'like', "%{$search}%")
                    ->orWhere('ic_number', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('patients', compact('patients'));
    }

    // Show the create patient form
    public function create()
    {
        return view('patients-create');
    }

    // Store a new patient in the database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'ic_number' => 'required|string|max:255|unique:patients,ic_number',
            'patient_id' => 'required|string|max:255|unique:patients,patient_id',
            'phonenumber' => 'nullable|string|max:50',
            'gender' => 'required|string|max:50',
            'dob' => 'required|date',
            'allergies' => 'nullable|string|max:255',
        ]);

        Patient::create($validated);

        return redirect('/patients')->with('success', 'Patient created successfully.');
    }

    // Show a specific patient's profile and their SOAP notes
    public function show($id)
    {
        $patient = Patient::with(['consultations' => function ($query) {
            $query->latest();
        }])->findOrFail($id);

        return view('patient-profile', compact('patient'));
=======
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
>>>>>>> origin/master
    }
}