@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex items-center gap-4">
        <button
            onclick="window.history.back()"
            class="p-2 hover:bg-white rounded-xl text-slate-500 transition-all border border-transparent hover:border-slate-200 hover:shadow-sm"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>
        <div class="space-y-1">
            <h2 class="text-3xl font-bold text-slate-900 tracking-tight">New Consultation</h2>
            <p class="text-slate-500 font-medium">Start a new clinical session with AI assistance</p>
        </div>
    </div>

    <form method="POST" action="{{ route('consultations.store') }}" class="space-y-8">
        @csrf

        <!-- Patient Selection -->
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-slate-900 tracking-tight">Select Patient</h3>
                <button
                    type="button"
                    onclick="document.getElementById('add-patient-modal').classList.remove('hidden')"
                    class="flex items-center gap-2 px-5 py-2.5 bg-indigo-50 text-indigo-600 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-all border border-indigo-100"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                    Add New Patient
                </button>
            </div>

            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input
                    type="text"
                    placeholder="Search patients by name..."
                    class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none shadow-sm"
                    name="patient_search"
                />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($patients ?? [] as $patient)
                    <label class="relative">
                        <input
                            type="radio"
                            name="patient_id"
                            value="{{ $patient['id'] }}"
                            class="sr-only peer"
                        />
                        <div class="p-4 bg-white border-2 border-slate-100 rounded-2xl cursor-pointer peer-checked:border-indigo-500 peer-checked:bg-indigo-50 transition-all hover:shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 font-bold text-sm">
                                    @php $initials = collect(explode(' ', $patient['name']))->map(fn($name) => strtoupper(substr($name, 0, 1)))->join(''); @endphp
                                    {{ $initials }}
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900 text-sm">{{ $patient['name'] }}</div>
                                    <div class="text-xs text-slate-500">ID: #{{ str_pad($patient['id'], 4, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>
        </div>

        <!-- Clinical Notes -->
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-slate-900 tracking-tight">Clinical Notes</h3>
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        class="flex items-center gap-2 px-4 py-2 bg-indigo-50 text-indigo-600 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-all border border-indigo-100"
                    >
                        id="ai-analyze-btn"
                        onclick="analyzeWithAI()"
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                        </svg>
                        AI Analyze
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Chief Complaint</label>
                        <textarea
                            name="chief_complaint"
                                id="chief_complaint"
                            rows="3"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none resize-none"
                            placeholder="Patient's main concern..."
                        ></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Symptoms</label>
                        <textarea
                            name="symptoms"
                                id="symptoms"
                            rows="4"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none resize-none"
                            placeholder="Detailed symptoms description..."
                        ></textarea>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Doctor Notes</label>
                        <textarea
                            name="doctor_notes"
                                id="doctor_notes"
                            rows="7"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none resize-none"
                            placeholder="Clinical observations and treatment plan..."
                        ></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vitals -->
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
            <h3 class="text-xl font-bold text-slate-900 tracking-tight">Vital Signs</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Blood Pressure</label>
                    <input
                        type="text"
                        name="blood_pressure"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="120/80"
                    />
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Heart Rate</label>
                    <input
                        type="number"
                        name="heart_rate"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="72"
                    />
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Temperature</label>
                    <input
                        type="number"
                        step="0.1"
                        name="temperature"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="36.7"
                    />
                </div>
            </div>
        </div>

        <!-- SOAP Notes -->
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
            <h3 class="text-xl font-bold text-slate-900 tracking-tight">SOAP Notes</h3>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Subjective</label>
                        <textarea
                            name="subjective"
                                id="soap_subjective"
                            rows="4"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none resize-none"
                            placeholder="Patient's reported symptoms and history..."
                        ></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Objective</label>
                        <textarea
                            name="objective"
                                id="soap_objective"
                            rows="4"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none resize-none"
                            placeholder="Clinical findings and observations..."
                        ></textarea>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Assessment</label>
                        <textarea
                            name="assessment"
                                id="soap_assessment"
                            rows="4"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none resize-none"
                            placeholder="Diagnosis and clinical impression..."
                        ></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Plan</label>
                        <textarea
                            name="plan"
                                id="soap_plan"
                            rows="4"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none resize-none"
                            placeholder="Treatment plan and follow-up..."
                        ></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-4">
            <button
                type="button"
                onclick="window.history.back()"
                class="px-8 py-3 bg-white border border-slate-200 text-slate-600 rounded-2xl font-bold text-sm hover:bg-slate-50 transition-all"
            >
                Cancel
            </button>
            <button
                type="submit"
                class="px-10 py-3 bg-indigo-600 text-white rounded-2xl font-bold text-sm hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100"
            >
                Save Consultation
            </button>
        </div>
    </form>

    <!-- Add Patient Modal -->
    <div id="add-patient-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-8 rounded-[2rem] max-w-md w-full mx-4 space-y-6">
            <h3 class="text-xl font-bold text-slate-900">Add New Patient</h3>

            <form class="space-y-4">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Full Name</label>
                    <input
                        type="text"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="Enter patient name"
                    />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Date of Birth</label>
                        <input
                            type="date"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        />
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Gender</label>
                        <select class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Contact</label>
                    <input
                        type="tel"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="Phone number"
                    />
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button
                        type="button"
                        onclick="document.getElementById('add-patient-modal').classList.add('hidden')"
                        class="px-6 py-2 bg-slate-100 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-200 transition-all"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="px-6 py-2 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 transition-all"
                    >
                        Add Patient
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
async function analyzeWithAI() {
    const btn = document.getElementById('ai-analyze-btn');
    const chiefComplaint = document.getElementById('chief_complaint')?.value?.trim() ?? '';
    const symptoms       = document.getElementById('symptoms')?.value?.trim() ?? '';
    const doctorNotes    = document.getElementById('doctor_notes')?.value?.trim() ?? '';

    const combined = [
        chiefComplaint && ('Chief complaint: ' + chiefComplaint),
        symptoms       && ('Symptoms: ' + symptoms),
        doctorNotes    && ('Doctor notes: ' + doctorNotes),
    ].filter(Boolean).join('\n');

    if (!combined) {
        alert('Please fill in at least one of Chief Complaint, Symptoms, or Doctor Notes before analyzing.');
        return;
    }

    btn.disabled = true;
    btn.textContent = 'Analyzing...';

    try {
        const res = await fetch('/api/generate-soap', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '',
            },
            credentials: 'same-origin',
            body: JSON.stringify({ transcript: combined }),
        });

        const data = await res.json();
        if (!res.ok) throw new Error(data.message ?? 'SOAP generation failed.');

        const soap = data.soap ?? {};
        if (soap.subjective)  document.getElementById('soap_subjective').value  = soap.subjective;
        if (soap.objective)   document.getElementById('soap_objective').value   = soap.objective;
        if (soap.assessment)  document.getElementById('soap_assessment').value  = soap.assessment;
        if (soap.plan)        document.getElementById('soap_plan').value        = soap.plan;

        if (data.chief_complaint && !document.getElementById('chief_complaint').value)
            document.getElementById('chief_complaint').value = data.chief_complaint;
        if (data.symptoms && !document.getElementById('symptoms').value)
            document.getElementById('symptoms').value = data.symptoms;
    } catch (err) {
        alert('AI analysis failed: ' + err.message);
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg> AI Analyze';
    }
}
</script>
@endpush