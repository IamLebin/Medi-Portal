<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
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
        return response()->json(Patient::latest()->get());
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
        $patient = Patient::find($id);

        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        return response()->json($patient);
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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $patient = Patient::find($id);

        if (!$patient) {
            return response()->json(['message' => 'Patient not found'], 404);
        }

        $patient->delete();

        return response()->json(['message' => 'Patient deleted successfully']);
    }
}
