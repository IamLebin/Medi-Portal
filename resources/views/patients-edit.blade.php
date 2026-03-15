@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-12">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-3xl font-bold text-slate-900">Edit Patient Profile</h2>
            <p class="text-slate-500">Update patient details and clinical profile information.</p>
        </div>
        <a href="{{ route('patients.show', $patient->id) }}" class="px-6 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-slate-700 font-bold hover:bg-white">
            Back to profile
        </a>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-100 p-4 text-rose-800">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('patients.update', $patient->id) }}" method="POST" class="space-y-6 bg-white rounded-[2.5rem] border border-slate-100 p-10 shadow-sm">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="text-sm font-bold text-slate-600">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $patient->name) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" required>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-600">Patient ID</label>
                <input type="text" name="patient_id" value="{{ old('patient_id', $patient->patient_id) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" required>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-600">IC Number</label>
                <input type="text" name="ic_number" value="{{ old('ic_number', $patient->ic_number) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" required>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-600">Phone Number</label>
                <input type="text" name="phonenumber" value="{{ old('phonenumber', $patient->phonenumber) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            <div>
                <label class="text-sm font-bold text-slate-600">Gender</label>
                <select name="gender" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    <option value="Female" {{ old('gender', $patient->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Male" {{ old('gender', $patient->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Other" {{ old('gender', $patient->gender) === 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-600">Date of Birth</label>
                <input type="date" name="dob" value="{{ old('dob', optional($patient->dob)->toDateString()) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" required>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-600">Blood Type</label>
                <input type="text" name="blood_type" value="{{ old('blood_type', $patient->blood_type) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. A+">
            </div>

            <div>
                <label class="text-sm font-bold text-slate-600">Height (cm)</label>
                <input type="number" step="0.01" name="height_cm" value="{{ old('height_cm', $patient->height_cm) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. 170">
            </div>

            <div>
                <label class="text-sm font-bold text-slate-600">Weight (kg)</label>
                <input type="number" step="0.01" name="weight_kg" value="{{ old('weight_kg', $patient->weight_kg) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. 65">
            </div>

            <div>
                <label class="text-sm font-bold text-slate-600">BMI</label>
                <input type="number" step="0.01" name="bmi" value="{{ old('bmi', $patient->bmi) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. 22.5">
            </div>

            <div class="md:col-span-2">
                <label class="text-sm font-bold text-slate-600">Allergies</label>
                <input type="text" name="allergies" value="{{ old('allergies', $patient->allergies) }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. Penicillin, None">
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('patients.show', $patient->id) }}" class="px-8 py-3 rounded-2xl border border-slate-200 text-slate-600 hover:bg-slate-50">Cancel</a>
            <button type="submit" class="px-8 py-3 rounded-2xl bg-indigo-600 text-white font-bold hover:bg-indigo-700">Save Changes</button>
        </div>
    </form>
</div>
@endsection
