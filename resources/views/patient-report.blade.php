@extends('layouts.app')

@section('content')
<div class="space-y-8">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <h2 class="text-3xl font-bold text-slate-900 tracking-tight">{{ $patient['name'] }} - Report</h2>
        <a href="{{ route('reports.patient.show', $patient['id']) }}" class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 shadow-xl">
            Export PDF
        </a>
    </div>

    <!-- Patient Summary -->
    <div class="bg-white p-8 rounded-2xl shadow-sm flex flex-col md:flex-row gap-8 items-start">
        <div class="flex-1 space-y-4">
            <p class="text-sm font-medium">ID: #{{ $patient['display_id'] ?? str_pad($patient['id'], 4, '0', STR_PAD_LEFT) }} • {{ $patient['gender'] }}</p>
            <p class="text-sm font-medium">Age: {{ $patient['age'] }}</p>
            <p class="text-sm font-medium">Blood Type: {{ $patient['blood_type'] }}</p>
            <p class="text-sm font-medium">Allergies: {{ $patient['allergies'] ?? 'None' }}</p>
        </div>
    </div>

    <!-- Symptoms and AI Suggestions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm">
            <h3 class="font-bold mb-2">Detected Symptoms</h3>
            <ul>
                @forelse($patientSymptoms[$patient['id']] ?? [] as $symptom)
                    <li>{{ $symptom }}</li>
                @empty
                    <li>No symptoms recorded.</li>
                @endforelse
            </ul>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm">
            <h3 class="font-bold mb-2">AI Suggestions</h3>
            <ul>
                @forelse($aiConditions[$patient['id']] ?? [] as $cond)
                    <li>{{ $cond }}</li>
                @empty
                    <li>No AI suggestions.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- SOAP Notes -->
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <h3 class="font-bold mb-4">SOAP Notes</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-slate-100 p-4 rounded-lg">Subjective: {{ $soap[$patient['id']]['subjective'] ?? 'N/A' }}</div>
            <div class="bg-slate-100 p-4 rounded-lg">Objective: {{ $soap[$patient['id']]['objective'] ?? 'N/A' }}</div>
            <div class="bg-slate-100 p-4 rounded-lg">Assessment: {{ $soap[$patient['id']]['assessment'] ?? 'N/A' }}</div>
            <div class="bg-slate-100 p-4 rounded-lg">Plan: {{ $soap[$patient['id']]['plan'] ?? 'N/A' }}</div>
        </div>
    </div>

</div>
@endsection