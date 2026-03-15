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

<<<<<<< Updated upstream
        <!-- Clinical Notes -->
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-slate-900 tracking-tight">Clinical Notes</h3>
                <div class="flex items-center gap-2">
=======
        <form method="POST" action="{{ route('consultations.store') }}" class="space-y-8">
            @csrf
            <input type="hidden" name="transcript" id="consultation_transcript" />
            <input type="hidden" name="sanitized_transcript" id="sanitized_transcript" />
            <input type="hidden" name="accepted_diagnosis_suggestions" id="accepted_diagnosis_suggestions" value="[]" />
            <input type="hidden" name="accepted_medication_suggestions" id="accepted_medication_suggestions" value="[]" />
            <input type="hidden" name="clinical_alert_flags" id="clinical_alert_flags" value="[]" />
            <input type="hidden" name="doctor_declaration_confirmed" id="doctor_declaration_confirmed" value="0" />
            <input type="hidden" name="doctor_signature_data" id="doctor_signature_data" />

            <div id="step-capture" class="space-y-8">

            <!-- Patient Selection -->
            <div id="patient-selection-card" class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-bold text-slate-900 tracking-tight">Select Patient</h3>
>>>>>>> Stashed changes
                    <button
                        type="button"
                        class="flex items-center gap-2 px-4 py-2 bg-indigo-50 text-indigo-600 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-all border border-indigo-100"
                    >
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
                            rows="3"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none resize-none"
                            placeholder="Patient's main concern..."
                        ></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Symptoms</label>
                        <textarea
                            name="symptoms"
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

<<<<<<< Updated upstream
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Heart Rate</label>
                    <input
                        type="number"
                        name="heart_rate"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="72"
                    />
=======
                <div id="patient-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($patients ?? [] as $patient)
                        @php
                            $latestVitals = $latestVitalsByPatient[$patient['id']] ?? [];
                            $isSelectedPatient = (string) ($selectedPatientId ?? '') === (string) $patient['id'];
                        @endphp
                        <label class="relative" data-patient-item data-patient-name="{{ strtolower($patient['name']) }}">
                            <input
                                type="radio"
                                name="patient_id"
                                value="{{ $patient['id'] }}"
                                data-patient-name="{{ $patient['name'] }}"
                                data-patient-allergies="{{ strtolower($patient['allergies'] ?? '') }}"
                                data-blood-type="{{ $patient['blood_type'] ?? '' }}"
                                data-height-cm="{{ $patient['height_cm'] ?? '' }}"
                                data-weight-kg="{{ $patient['weight_kg'] ?? '' }}"
                                data-bmi="{{ $patient['bmi'] ?? '' }}"
                                data-last-bp="{{ $latestVitals['blood_pressure'] ?? '' }}"
                                data-last-hr="{{ $latestVitals['heart_rate'] ?? '' }}"
                                data-last-temp="{{ $latestVitals['temperature'] ?? '' }}"
                                data-last-vital-date="{{ $latestVitals['date'] ?? '' }}"
                                {{ $isSelectedPatient ? 'checked' : '' }}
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
>>>>>>> Stashed changes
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
                            rows="4"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none resize-none"
                            placeholder="Patient's reported symptoms and history..."
                        ></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Objective</label>
                        <textarea
                            name="objective"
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
                            rows="4"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none resize-none"
                            placeholder="Diagnosis and clinical impression..."
                        ></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Plan</label>
                        <textarea
                            name="plan"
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
<<<<<<< Updated upstream
            </form>
        </div>
    </div>
</div>
@endsection
=======

                <div id="patient-latest-vitals" class="hidden rounded-2xl border border-indigo-100 bg-indigo-50 px-5 py-4">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-widest text-indigo-700">Latest Recorded Vitals</p>
                            <p id="patient-latest-vitals-meta" class="mt-1 text-xs font-medium text-slate-600">No previous vitals found.</p>
                        </div>
                        <span class="rounded-full bg-white px-3 py-1 text-[10px] font-bold uppercase tracking-widest text-indigo-700 border border-indigo-100">History</span>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold">
                        <span id="patient-last-bp" class="rounded-lg border border-indigo-100 bg-white px-3 py-1 text-slate-700">BP: -</span>
                        <span id="patient-last-hr" class="rounded-lg border border-indigo-100 bg-white px-3 py-1 text-slate-700">HR: -</span>
                        <span id="patient-last-temp" class="rounded-lg border border-indigo-100 bg-white px-3 py-1 text-slate-700">Temp: -</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,2fr)_minmax(320px,1fr)] gap-8">
                <div class="space-y-6">
                    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden flex flex-col min-h-[32rem]">
                        <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/80">
                            <div>
                                <h3 class="text-xl font-bold text-slate-900 tracking-tight">Live Transcript</h3>
                                <p id="recordingStatusLabel" class="text-sm text-slate-500 mt-1">Ready to record</p>
                            </div>
                            <div id="recordingStatusBadge" class="flex items-center gap-2 bg-slate-100 text-slate-600 px-3 py-1.5 rounded-full text-xs font-bold tracking-wide">
                                <span id="recordingDot" class="w-2 h-2 rounded-full bg-slate-400"></span>
                                <span id="recordingStatusText">READY</span>
                            </div>
                        </div>

                        <div id="waveformContainer" class="hidden px-8 py-5 bg-indigo-50 border-b border-indigo-100">
                            <div class="flex items-center gap-3">
                                <span class="h-2.5 w-2.5 rounded-full bg-rose-500 animate-ping"></span>
                                <span id="waveformStatus" class="text-sm font-semibold text-indigo-700">Recording</span>
                            </div>
                            <div class="mt-5 grid grid-cols-12 gap-1 items-end h-16">
                                <span class="h-5 rounded-full bg-indigo-500 animate-pulse"></span>
                                <span class="h-10 rounded-full bg-indigo-500 animate-pulse" style="animation-duration: 1.15s"></span>
                                <span class="h-7 rounded-full bg-indigo-500 animate-pulse" style="animation-duration: 0.95s"></span>
                                <span class="h-14 rounded-full bg-indigo-500 animate-pulse" style="animation-duration: 1.3s"></span>
                                <span class="h-8 rounded-full bg-indigo-500 animate-pulse"></span>
                                <span class="h-12 rounded-full bg-indigo-500 animate-pulse" style="animation-duration: 1.05s"></span>
                                <span class="h-6 rounded-full bg-indigo-500 animate-pulse" style="animation-duration: 1.25s"></span>
                                <span class="h-16 rounded-full bg-indigo-500 animate-pulse" style="animation-duration: 0.9s"></span>
                                <span class="h-9 rounded-full bg-indigo-500 animate-pulse"></span>
                                <span class="h-11 rounded-full bg-indigo-500 animate-pulse" style="animation-duration: 1.35s"></span>
                                <span class="h-7 rounded-full bg-indigo-500 animate-pulse"></span>
                                <span class="h-13 rounded-full bg-indigo-500 animate-pulse" style="animation-duration: 1.1s"></span>
                            </div>
                        </div>

                        <div id="transcriptPanel" class="flex-1 p-4 bg-white overflow-y-auto">
                            <textarea id="transcript-display" class="w-full h-full min-h-[18rem] bg-transparent border-none resize-none focus:ring-0 outline-none text-sm text-slate-700 leading-relaxed" placeholder="Start recording or type the consultation transcript directly here..."></textarea>
                        </div>

                        <div id="audioReplayContainer" class="px-8 py-6 border-t border-slate-100 bg-slate-50/70">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Recorded Audio Replay</p>
                            <audio id="recordedAudioPlayer" controls class="w-full"></audio>
                            <p id="recorded-audio-meta" class="mt-3 text-xs text-slate-500">No audio available yet.</p>
                            <a id="download-recording" href="#" class="mt-4 hidden inline-flex rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-700 transition-all">Download Recording</a>

                            <label for="audio-upload" class="mt-5 block text-xs font-bold uppercase tracking-wider text-slate-500">Upload Audio File</label>
                            <input id="audio-upload" type="file" accept="audio/*" class="mt-2 block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700" />
                            <p id="upload-file-name" class="mt-2 text-xs text-slate-500">No file selected.</p>
                            <p id="upload-transcript-status" class="mt-1 text-xs text-slate-500">Upload transcript: idle</p>
                        </div>
                    </div>

                    <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-xl font-bold text-slate-900 tracking-tight">Doctor Manual Notes</h3>
                                <p class="text-sm text-slate-500 mt-1">Add clinical context before AI review.</p>
                            </div>
                            <span class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-xl font-bold text-sm border border-indigo-100">Step 1</span>
                        </div>
                        <textarea id="manualNotesTextarea" class="w-full min-h-[12rem] px-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-sm text-slate-700 outline-none resize-none" placeholder="Add your quick notes, concerns, or context for AI..."></textarea>

                        <div class="pt-2 border-t border-slate-100">
                            <label for="ai-result-debug" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">AI Raw Result Preview</label>
                            <textarea id="ai-result-debug" readonly class="w-full min-h-[10rem] px-4 py-3 bg-slate-900 text-emerald-300 border border-slate-700 rounded-2xl text-xs font-mono outline-none resize-none" placeholder="Raw/parsed AI output will appear here for debugging..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6 sticky top-8">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-bold text-slate-900 tracking-tight">Quick Vitals</h3>
                            <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">Live Assist</span>
                        </div>

                        <div class="space-y-4">
                            <div class="p-4 bg-indigo-50 rounded-2xl border border-indigo-100">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Blood Pressure</span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-600">Detected</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <input id="bp-field" type="text" class="w-full px-3 py-2 bg-white border border-indigo-100 rounded-xl text-xl font-bold text-slate-900 outline-none focus:ring-2 focus:ring-indigo-400" placeholder="120/80" />
                                    <span class="text-xs font-semibold text-slate-500">mmHg</span>
                                </div>
                            </div>

                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Temperature</span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Parsed</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <input id="temp-field" type="number" step="0.1" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xl font-bold text-slate-900 outline-none focus:ring-2 focus:ring-emerald-400" placeholder="37.0" />
                                    <span class="text-xs font-semibold text-slate-500">°C</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 space-y-3">
                            <h4 class="text-xs font-bold uppercase tracking-widest text-slate-500">AI Clinical Highlights</h4>
                            <div class="p-4 rounded-2xl bg-indigo-50 text-sm text-indigo-900 flex gap-3">
                                <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                <p id="subjective-box">Key patient statements will appear here while the transcript builds.</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-slate-100 text-sm text-slate-700 flex gap-3">
                                <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"></path>
                                </svg>
                                <p id="plan-box">Suggested plan items or prescribed treatments mentioned in speech will appear here.</p>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex flex-col gap-3">
                            <button id="primaryRecordingBtn" type="button" class="group w-full px-5 py-4 bg-indigo-600 text-white rounded-2xl font-bold text-sm hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100 inline-flex items-center justify-center gap-3">
                                <span id="primaryRecordingIcon" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/15">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 1v11m0 0a3 3 0 003-3V6a3 3 0 10-6 0v3a3 3 0 003 3zm0 0v4m-4 0h8"></path>
                                    </svg>
                                </span>
                                <span id="primaryRecordingText">Start Recording</span>
                            </button>

                            <button id="ai-analyze-btn" type="button" onclick="analyzeWithAI()" class="w-full px-5 py-4 bg-indigo-50 text-indigo-700 rounded-2xl font-bold text-sm hover:bg-indigo-100 transition-all border border-indigo-100 inline-flex items-center justify-center gap-3 shadow-sm">
                                <span id="ai-analyze-icon" class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-indigo-600 border border-indigo-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                    </svg>
                                </span>
                                <span id="ai-analyze-btn-text">AI Analyze</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button
                    id="next-to-review-btn"
                    type="button"
                    onclick="goToReviewStep()"
                    class="hidden px-10 py-3 bg-indigo-600 text-white rounded-2xl font-bold text-sm hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100"
                >
                    Next: Analyze &amp; Review
                </button>
            </div>
            </div>

            <div id="step-review" class="hidden space-y-8">

            <div class="relative overflow-hidden rounded-[2.5rem] border border-indigo-100 bg-gradient-to-br from-slate-50 via-white to-indigo-50 p-8 shadow-lg shadow-indigo-100/40">
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-indigo-200/30 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-20 left-10 h-52 w-52 rounded-full bg-slate-200/50 blur-3xl"></div>
                <div class="relative flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-[0.22em] text-indigo-700">Step 2</p>
                        <h3 class="mt-2 text-3xl font-black tracking-tight text-slate-900">Analyze &amp; Clinical Review</h3>
                        <p class="mt-2 max-w-2xl text-sm font-medium text-slate-600">Review AI output, verify vitals and SOAP notes, accept suggestions, then sign and finalize.</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)] gap-8">
                <div class="space-y-8">
                    <!-- Clinical Notes -->
                    <div class="bg-white p-8 rounded-[2.5rem] border border-slate-200 shadow-md shadow-slate-100/60 space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-xl font-black text-slate-900 tracking-tight">Clinical Notes</h3>
                                <p class="text-sm text-slate-600 mt-1">AI-generated core history and clinician notes.</p>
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
                                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 outline-none resize-none focus:ring-2 focus:ring-indigo-400"
                                        placeholder="AI will extract the chief complaint from the transcript..."
                                    ></textarea>
                                </div>

                                <div class="space-y-2">
                                    <label class="text-sm font-bold text-slate-700">Symptoms</label>
                                    <textarea
                                        name="symptoms"
                                            id="symptoms"
                                        rows="4"
                                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 outline-none resize-none focus:ring-2 focus:ring-indigo-400"
                                        placeholder="AI will extract symptoms from the transcript..."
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
                                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 outline-none resize-none focus:ring-2 focus:ring-indigo-400"
                                        placeholder="AI will generate doctor notes from the transcript..."
                                    ></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SOAP Notes -->
                    <div class="bg-white p-8 rounded-[2.5rem] border border-indigo-100 shadow-md shadow-indigo-100/50 space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-xl font-black text-indigo-900 tracking-tight">SOAP Notes</h3>
                                <p class="text-sm text-slate-600 mt-1">Structured documentation generated from transcript context.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <div class="space-y-4">
                                <div class="space-y-2">
                                    <label class="text-sm font-bold text-slate-700">Subjective</label>
                                    <textarea
                                        name="subjective"
                                            id="soap_subjective"
                                        rows="4"
                                        class="h-44 w-full px-4 py-3 bg-indigo-50/40 border border-indigo-100 rounded-2xl text-sm text-slate-700 outline-none resize-none focus:ring-2 focus:ring-indigo-400"
                                        placeholder="AI-generated subjective findings..."
                                    ></textarea>
                                </div>

                                <div class="space-y-2">
                                    <label class="text-sm font-bold text-slate-700">Objective</label>
                                    <textarea
                                        name="objective"
                                            id="soap_objective"
                                        rows="4"
                                        class="h-44 w-full px-4 py-3 bg-indigo-50/40 border border-indigo-100 rounded-2xl text-sm text-slate-700 outline-none resize-none focus:ring-2 focus:ring-indigo-400"
                                        placeholder="AI-generated objective findings..."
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
                                        class="h-44 w-full px-4 py-3 bg-indigo-50/40 border border-indigo-100 rounded-2xl text-sm text-slate-700 outline-none resize-none focus:ring-2 focus:ring-indigo-400"
                                        placeholder="AI-generated assessment..."
                                    ></textarea>
                                </div>

                                <div class="space-y-2">
                                    <label class="text-sm font-bold text-slate-700">Plan</label>
                                    <textarea
                                        name="plan"
                                            id="soap_plan"
                                        rows="4"
                                        class="h-44 w-full px-4 py-3 bg-indigo-50/40 border border-indigo-100 rounded-2xl text-sm text-slate-700 outline-none resize-none focus:ring-2 focus:ring-indigo-400"
                                        placeholder="AI-generated plan..."
                                    ></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4 pt-2">
                            <div class="rounded-2xl border border-indigo-100 bg-gradient-to-br from-indigo-50 to-slate-50 p-5">
                                <div class="text-[11px] font-bold uppercase tracking-widest text-indigo-700">AI Diagnosis Suggestions</div>
                                <div id="diagnosis-chip-container" class="mt-3 flex flex-wrap gap-2"></div>
                                <div class="mt-3 flex items-center gap-2">
                                    <input id="diagnosis-other-input" type="text" class="w-full rounded-xl border border-indigo-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 outline-none focus:ring-2 focus:ring-indigo-400" placeholder="Other diagnosis..." />
                                    <button id="diagnosis-other-add" type="button" class="rounded-xl bg-indigo-600 px-3 py-2 text-xs font-bold text-white hover:bg-indigo-700">Add</button>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-gradient-to-br from-slate-50 to-indigo-50 p-5">
                                <div class="text-[11px] font-bold uppercase tracking-widest text-indigo-700">AI Medication Suggestions</div>
                                <p class="mt-1 text-[11px] font-medium text-slate-500">Includes dosage and daily frequency when available.</p>

                                <div class="mt-4 overflow-x-auto rounded-2xl border border-slate-200 bg-white">
                                    <table class="min-w-full text-sm">
                                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                                            <tr>
                                                <th class="px-4 py-3 text-left font-bold">Medication Name</th>
                                                <th class="px-4 py-3 text-left font-bold">Amount &amp; Dosage</th>
                                                <th class="px-4 py-3 text-left font-bold">Reason for Prescribing</th>
                                                <th class="px-4 py-3 text-left font-bold">Doctor Notes (Optional)</th>
                                            </tr>
                                        </thead>
                                        <tbody id="prescription-table-body" class="divide-y divide-slate-100">
                                            <tr>
                                                <td colspan="4" class="px-4 py-4 text-xs font-medium text-slate-500">No medication suggestions yet. Run AI Analyze to populate prescriptions.</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-4 flex justify-center">
                                    <button id="prescription-add-row-btn" type="button" class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-bold text-white hover:bg-indigo-700">+ Add Medication Row</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    <!-- Vitals -->
                    <div class="bg-white p-8 rounded-[2.5rem] border border-indigo-100 shadow-md shadow-indigo-100/40 space-y-6">
                        <div>
                            <h3 class="text-xl font-black text-indigo-900 tracking-tight">Vital Signs</h3>
                            <p class="text-sm text-slate-600 mt-1">Auto-detected or inferred by AI from the transcript.</p>
                        </div>

                        <div id="vitals-comparison-card" class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <h4 class="text-xs font-black uppercase tracking-widest text-slate-700">Previous vs Current</h4>
                                <span id="vitals-comparison-status" class="rounded-full bg-emerald-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-700">No Significant Change</span>
                            </div>
                            <p id="vitals-comparison-meta" class="mt-2 text-xs font-medium text-slate-600">Select a patient to compare with latest recorded vitals.</p>
                            <div id="vitals-comparison-list" class="mt-3 space-y-2 text-xs text-slate-700"></div>
                        </div>

                        <div class="grid grid-cols-1 gap-5">
                            <div class="space-y-2 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <label class="text-xs font-black uppercase tracking-widest text-slate-700">Blood Pressure</label>
                                <input
                                    type="text"
                                    name="blood_pressure"
                                    id="blood_pressure"
                                    class="w-full px-4 py-3 bg-white border border-slate-300 rounded-xl text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-indigo-400"
                                    placeholder="AI-generated"
                                />
                            </div>

                            <div class="space-y-2 rounded-2xl border border-indigo-100 bg-indigo-50 p-4">
                                <label class="text-xs font-black uppercase tracking-widest text-indigo-700">Heart Rate</label>
                                <input
                                    type="text"
                                    name="heart_rate"
                                    id="heart_rate"
                                    class="w-full px-4 py-3 bg-white border border-indigo-200 rounded-xl text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-indigo-400"
                                    placeholder="AI-generated"
                                />
                            </div>

                            <div class="space-y-2 rounded-2xl border border-amber-100 bg-amber-50 p-4">
                                <label class="text-xs font-black uppercase tracking-widest text-amber-700">Temperature</label>
                                <input
                                    type="text"
                                    inputmode="decimal"
                                    name="temperature"
                                    id="temperature"
                                    class="w-full px-4 py-3 bg-white border border-amber-200 rounded-xl text-sm font-bold text-slate-700 outline-none focus:ring-2 focus:ring-amber-400"
                                    placeholder="AI-generated"
                                />
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-8 rounded-[2.5rem] border border-slate-200 shadow-md shadow-slate-100/60">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-xl font-black text-slate-900 tracking-tight">Clinical Alerts</h3>
                                <p class="text-sm text-slate-600 mt-1">Contradictions and AI warning flags that need clinician attention.</p>
                            </div>
                            <span id="clinical-alert-count" class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">0 Alerts</span>
                        </div>
                        <div id="clinical-alerts-list" class="mt-4 space-y-3">
                            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">No contradictions detected yet.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-4">
                <button
                    type="button"
                    id="back-to-recording-btn"
                    onclick="backToCaptureStep()"
                    class="px-8 py-3 bg-white border border-slate-200 text-slate-600 rounded-2xl font-bold text-sm hover:bg-slate-50 transition-all"
                >
                    Back to Recording
                </button>
                <button
                    type="button"
                    id="open-verification-modal-btn"
                    class="px-10 py-3 bg-indigo-600 text-white rounded-2xl font-bold text-sm hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100"
                >
                    Save Consultation
                </button>
            </div>
            </div>
        </form>

        <div id="verification-modal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm p-4">
            <div class="mx-auto mt-10 max-w-2xl rounded-[2rem] bg-white p-8 shadow-2xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-2xl font-bold text-slate-900">Final Verification</h3>
                    <button type="button" id="verification-close-btn" class="rounded-lg px-3 py-1 text-slate-500 hover:bg-slate-100">&times;</button>
                </div>

                <div class="mt-5 rounded-2xl border border-indigo-100 bg-indigo-50 px-5 py-4 text-sm text-indigo-900">
                    I confirm this AI-generated record is accurate.
                </div>

                <label class="mt-4 flex items-start gap-3 text-sm font-medium text-slate-700">
                    <input type="checkbox" id="declaration-checkbox" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" />
                    <span>I hereby declare that<br>I have reviewed and confirmed all AI suggestions, alerts, and SOAP fields before ending the consultation.</span>
                </label>

                <div class="mt-6">
                    <div class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-500">Doctor Signature</div>
                    <canvas id="signature-canvas" width="720" height="220" class="w-full touch-none rounded-2xl border border-slate-200 bg-white"></canvas>
                    <div class="mt-3 flex items-center justify-between">
                        <p class="text-xs text-slate-500">Use mouse, touch, or stylus to sign.</p>
                        <button type="button" id="clear-signature-btn" class="rounded-xl border border-slate-200 px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-50">Clear Signature</button>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" id="verification-cancel-btn" class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50">Cancel</button>
                    <button type="button" id="verification-submit-btn" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700">Confirm &amp; Save</button>
                </div>
            </div>
        </div>

        <!-- Add Patient Modal -->
        <div id="add-patient-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white p-8 rounded-[2rem] max-w-md w-full mx-4 space-y-6">
                <h3 class="text-xl font-bold text-slate-900">Add New Patient</h3>

                <form id="add-patient-form" class="space-y-4">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Full Name</label>
                        <input
                            id="new-patient-name"
                            name="name"
                            type="text"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                            placeholder="Enter patient name"
                            required
                        />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700">Date of Birth</label>
                            <input
                                id="new-patient-dob"
                                name="dob"
                                type="date"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                                required
                            />
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700">Gender</label>
                            <select id="new-patient-gender" name="gender" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none" required>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Contact</label>
                        <input
                            id="new-patient-contact"
                            name="contact"
                            type="tel"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                            placeholder="Phone number"
                        />
                    </div>

                    <p id="add-patient-error" class="hidden text-sm font-medium text-rose-600"></p>

                    <div class="flex justify-end gap-3 pt-4">
                        <button
                            type="button"
                            onclick="document.getElementById('add-patient-modal').classList.add('hidden')"
                            class="px-6 py-2 bg-slate-100 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-200 transition-all"
                        >
                            Cancel
                        </button>
                        <button
                            id="add-patient-submit-btn"
                            type="submit"
                            class="px-6 py-2 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 transition-all"
                        >
                            Add Patient
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <!-- AI Loading Overlay -->
        <div id="ai-loading-overlay" class="hidden fixed inset-0 z-50 flex flex-col items-center justify-center bg-slate-900/60 backdrop-blur-sm">
            <div class="bg-white rounded-[2rem] shadow-2xl p-10 flex flex-col items-center gap-6 max-w-sm w-full mx-4">
                <div class="relative flex items-center justify-center w-20 h-20">
                    <svg class="absolute inset-0 w-20 h-20 animate-spin text-indigo-200" viewBox="0 0 80 80" fill="none">
                        <circle cx="40" cy="40" r="34" stroke="currentColor" stroke-width="6"/>
                    </svg>
                    <svg class="absolute inset-0 w-20 h-20 animate-spin text-indigo-600" style="animation-duration:1.1s" viewBox="0 0 80 80" fill="none">
                        <path d="M40 6 A34 34 0 0 1 74 40" stroke="currentColor" stroke-width="6" stroke-linecap="round"/>
                    </svg>
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                </div>
                <div class="text-center space-y-2">
                    <p class="text-lg font-bold text-slate-900">AI is analyzing...</p>
                    <p id="ai-loading-step" class="text-sm text-slate-500">Reading consultation transcript</p>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                    <div id="ai-loading-bar" class="h-1.5 rounded-full bg-indigo-500 transition-all duration-700" style="width:10%"></div>
                </div>
            </div>
        </div>

        <!-- AI Success Toast -->
        <div id="ai-success-toast" class="hidden fixed bottom-6 right-6 z-50 flex items-center gap-3 bg-emerald-600 text-white px-5 py-4 rounded-2xl shadow-2xl text-sm font-semibold max-w-xs">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
            <span id="ai-success-msg">SOAP note generated — all fields filled!</span>
            <button onclick="document.getElementById('ai-success-toast').classList.add('hidden')" class="ml-2 opacity-70 hover:opacity-100">&times;</button>
        </div>
    </div>
    @endsection

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const patientSearchInput = document.getElementById('patient_search');
        const patientItems = Array.from(document.querySelectorAll('[data-patient-item]'));
        const patientSearchEmpty = document.getElementById('patient-search-empty');
        const primaryBtn = document.getElementById('primaryRecordingBtn');
        const primaryBtnText = document.getElementById('primaryRecordingText');
        const primaryBtnIcon = document.getElementById('primaryRecordingIcon');
        const statusBadge = document.getElementById('recordingStatusBadge');
        const statusText = document.getElementById('recordingStatusText');
        const statusLabel = document.getElementById('recordingStatusLabel');
        const recordingDot = document.getElementById('recordingDot');
        const waveform = document.getElementById('waveformContainer');
        const waveformStatus = document.getElementById('waveformStatus');
        const transcriptPanel = document.getElementById('transcriptPanel');
        const transcriptPlaceholder = document.getElementById('transcriptPlaceholder');
        const manualNotesTextarea = document.getElementById('manualNotesTextarea');
        const transcriptField = document.getElementById('consultation_transcript');
        const audioReplayContainer = document.getElementById('audioReplayContainer');
        const recordedAudioPlayer = document.getElementById('recordedAudioPlayer');
        const recordedAudioMeta = document.getElementById('recorded-audio-meta');
        const downloadRecording = document.getElementById('download-recording');
        const audioUploadInput = document.getElementById('audio-upload');
        const uploadFileName = document.getElementById('upload-file-name');
        const uploadTranscriptStatus = document.getElementById('upload-transcript-status');
        const aiResultDebugBox = document.getElementById('ai-result-debug');
        const bpField = document.getElementById('bp-field');
        const tempField = document.getElementById('temp-field');
        const heartRateInput = document.getElementById('heart_rate');
        const subjectiveBox = document.getElementById('subjective-box');
        const planBox = document.getElementById('plan-box');
        const bloodPressureInput = document.getElementById('blood_pressure');
        const temperatureInput = document.getElementById('temperature');
        const patientLatestVitals = document.getElementById('patient-latest-vitals');
        const patientLatestVitalsMeta = document.getElementById('patient-latest-vitals-meta');
        const patientLastBp = document.getElementById('patient-last-bp');
        const patientLastHr = document.getElementById('patient-last-hr');
        const patientLastTemp = document.getElementById('patient-last-temp');
        const vitalsComparisonStatus = document.getElementById('vitals-comparison-status');
        const vitalsComparisonMeta = document.getElementById('vitals-comparison-meta');
        const vitalsComparisonList = document.getElementById('vitals-comparison-list');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
        const appBasePath = "{{ request()->getBasePath() }}";
        const generateSoapApiUrl = window.generateSoapApiUrl = (appBasePath ? appBasePath : '') + '/api/generate-soap';
        const generateSoapApiCandidates = window.generateSoapApiCandidates = Array.from(new Set([
            generateSoapApiUrl,
            '/api/generate-soap',
            '/index.php/api/generate-soap',
            'api/generate-soap',
        ]));
        const transcribeAudioApiCandidates = window.transcribeAudioApiCandidates = Array.from(new Set([
            '/index.php/api/transcribe-audio',
            (appBasePath ? appBasePath : '') + '/api/transcribe-audio',
            '/api/transcribe-audio',
        ]));
        const patientApiCandidates = Array.from(new Set([
            (appBasePath ? appBasePath : '') + '/api/patients',
            '/api/patients',
            '/index.php/api/patients',
            'api/patients',
        ]));
        const stepCapture = document.getElementById('step-capture');
        const stepReview = document.getElementById('step-review');
        const nextToReviewBtn = document.getElementById('next-to-review-btn');
        const consultationForm = document.querySelector('form[action*="consultations.store"], form[action*="/consultations"]');
        const sanitizedTranscriptInput = document.getElementById('sanitized_transcript');
        const acceptedDiagnosisInput = document.getElementById('accepted_diagnosis_suggestions');
        const acceptedMedicationInput = document.getElementById('accepted_medication_suggestions');
        const clinicalAlertFlagsInput = document.getElementById('clinical_alert_flags');
        const declarationConfirmedInput = document.getElementById('doctor_declaration_confirmed');
        const doctorSignatureDataInput = document.getElementById('doctor_signature_data');
        const diagnosisChipContainer = document.getElementById('diagnosis-chip-container');
        const medicationChipContainer = document.getElementById('medication-chip-container');
        const prescriptionTableBody = document.getElementById('prescription-table-body');
        const prescriptionAddRowBtn = document.getElementById('prescription-add-row-btn');
        const diagnosisOtherInput = document.getElementById('diagnosis-other-input');
        const diagnosisOtherAddBtn = document.getElementById('diagnosis-other-add');
        const clinicalAlertsList = document.getElementById('clinical-alerts-list');
        const clinicalAlertCount = document.getElementById('clinical-alert-count');
        const openVerificationModalBtn = document.getElementById('open-verification-modal-btn');
        const verificationModal = document.getElementById('verification-modal');
        const verificationCloseBtn = document.getElementById('verification-close-btn');
        const verificationCancelBtn = document.getElementById('verification-cancel-btn');
        const verificationSubmitBtn = document.getElementById('verification-submit-btn');
        const declarationCheckbox = document.getElementById('declaration-checkbox');
        const signatureCanvas = document.getElementById('signature-canvas');
        const clearSignatureBtn = document.getElementById('clear-signature-btn');
        const addPatientModal = document.getElementById('add-patient-modal');
        const addPatientForm = document.getElementById('add-patient-form');
        const addPatientNameInput = document.getElementById('new-patient-name');
        const addPatientDobInput = document.getElementById('new-patient-dob');
        const addPatientGenderInput = document.getElementById('new-patient-gender');
        const addPatientContactInput = document.getElementById('new-patient-contact');
        const addPatientError = document.getElementById('add-patient-error');
        const addPatientSubmitBtn = document.getElementById('add-patient-submit-btn');

        let showStep1 = true;
        let showStep2 = false;
        let isVerifiedSubmission = false;

        const clinicalSafetyState = {
            diagnosisSuggestions: [],
            medicationSuggestions: [],
            acceptedDiagnosis: [],
            acceptedMedications: [],
            alerts: [],
        };

        const medicationAlternativeMap = {
            penicillin: 'Azithromycin',
            amoxicillin: 'Doxycycline',
            sulfa: 'Nitrofurantoin',
            ibuprofen: 'Acetaminophen',
            aspirin: 'Clopidogrel',
        };

        const SpeechRecognitionClass = window.SpeechRecognition || window.webkitSpeechRecognition;
        const recognition = SpeechRecognitionClass ? new SpeechRecognitionClass() : null;

        let recorderStream = null;
        let mediaRecorder = null;
        let recordedChunks = [];
        let finalTranscript = '';
        const transcriptDisplay = document.getElementById('transcript-display');
        if (transcriptDisplay && transcriptField) {
            transcriptDisplay.addEventListener('input', () => {
                transcriptField.value = transcriptDisplay.value.trim();
                updateWizardUI();
            });
        }
        let recordingObjectUrl = null;
        let uploadedAudioUrl = null;
        let isRecording = false;
        let isPaused = false;
        let isListening = false;
        let shouldKeepListening = false;

        const escapeRegExp = (value) => String(value || '').replace(/[.*+?^${}()|[\]\\]/g, '\\$&');

        const sanitizeData = window.sanitizeData = (text) => {
            let sanitized = String(text || '');

            sanitized = sanitized.replace(/\+?\d[\d\s().-]{7,}\d/g, '[PHONE]');
            sanitized = sanitized.replace(/\b(?:mrn|patient\s*id|record\s*id|id)\s*[:#-]?\s*[a-z0-9-]{3,}\b/gi, '[ID]');
            sanitized = sanitized.replace(/\b\d{6,}\b/g, '[ID]');

            patientItems.forEach((item) => {
                const patientName = item.getAttribute('data-patient-name') || '';
                if (!patientName.trim()) {
                    return;
                }
                const fullName = patientName
                    .split(' ')
                    .filter(Boolean)
                    .map((part) => part.charAt(0).toUpperCase() + part.slice(1))
                    .join(' ');

                const nameRegex = new RegExp('\\b' + escapeRegExp(fullName) + '\\b', 'gi');
                sanitized = sanitized.replace(nameRegex, '[PATIENT]');
            });

            sanitized = sanitized.replace(/\b([A-Z][a-z]{1,20}\s+[A-Z][a-z]{1,20})\b/g, '[PATIENT]');
            return sanitized;
        };

        const getSelectedAllergies = () => {
            const selected = document.querySelector('input[name="patient_id"]:checked');
            const raw = selected?.getAttribute('data-patient-allergies') || '';

            return raw
                .split(',')
                .map((item) => item.trim().toLowerCase())
                .filter(Boolean);
        };

        const syncSafetyHiddenInputs = () => {
            const acceptedMedicationRows = getAcceptedMedicationsFromTable();
            if (acceptedMedicationRows) {
                clinicalSafetyState.acceptedMedications = acceptedMedicationRows;
            }

            if (acceptedDiagnosisInput) {
                acceptedDiagnosisInput.value = JSON.stringify(clinicalSafetyState.acceptedDiagnosis);
            }
            if (acceptedMedicationInput) {
                acceptedMedicationInput.value = JSON.stringify(clinicalSafetyState.acceptedMedications);
            }
            if (clinicalAlertFlagsInput) {
                clinicalAlertFlagsInput.value = JSON.stringify(clinicalSafetyState.alerts);
            }

            const transcriptText = getTranscriptText();
            if (sanitizedTranscriptInput) {
                sanitizedTranscriptInput.value = sanitizeData(transcriptText);
            }
        };

        const escapeHtml = (value) => String(value || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');

        const parseMedicationSuggestion = (entry) => {
            const raw = String(entry || '').trim();
            if (!raw) {
                return { name: '', dosage: '', reason: '' };
            }

            const inferDosageSuggestion = (name) => {
                const lower = String(name || '').toLowerCase();
                if (lower.includes('paracetamol') || lower.includes('acetaminophen')) return '500 mg, 3 times/day';
                if (lower.includes('ibuprofen')) return '400 mg, 3 times/day after meals';
                if (lower.includes('amoxicillin')) return '500 mg, 3 times/day';
                if (lower.includes('azithromycin')) return '500 mg, once/day';
                if (lower.includes('doxycycline')) return '100 mg, 2 times/day';
                if (lower.includes('cetirizine')) return '10 mg, once/day';
                if (lower.includes('omeprazole')) return '20 mg, once/day before breakfast';
                return '1 tablet, 2 times/day';
            };

            const parts = raw.split(/\s-\s|\|/).map((part) => part.trim()).filter(Boolean);

            if (parts.length >= 3) {
                return {
                    name: parts[0],
                    dosage: parts[1],
                    reason: parts.slice(2).join(' - '),
                };
            }

            if (parts.length === 2) {
                return {
                    name: parts[0],
                    dosage: parts[1],
                    reason: 'Symptom control',
                };
            }

            return {
                name: raw,
                dosage: inferDosageSuggestion(raw),
                reason: 'Symptom control',
            };
        };

        const serializeMedicationRow = (row) => {
            const name = row.querySelector('.med-name-input')?.value?.trim() || '';
            const dosage = row.querySelector('.med-dose-input')?.value?.trim() || '';
            const reason = row.querySelector('.med-reason-input')?.value?.trim() || '';

            return [name, dosage, reason].filter(Boolean).join(' - ');
        };

        const getAcceptedMedicationsFromTable = () => {
            if (!prescriptionTableBody) {
                return null;
            }

            const accepted = Array.from(prescriptionTableBody.querySelectorAll('tr[data-med-row="1"]'))
                .filter((row) => row.querySelector('.med-confirm-checkbox')?.checked)
                .map((row) => serializeMedicationRow(row))
                .filter(Boolean);

            return accepted;
        };

        const setMedicationRowMode = (row, accepted) => {
            const nameInput = row.querySelector('.med-name-input');
            const doseInput = row.querySelector('.med-dose-input');
            const reasonInput = row.querySelector('.med-reason-input');
            const notesInput = row.querySelector('.med-note-input');

            [nameInput, doseInput, reasonInput].forEach((input) => {
                if (!input) {
                    return;
                }
                input.readOnly = !accepted;
                input.classList.toggle('bg-white', accepted);
                input.classList.toggle('bg-slate-50', !accepted);
            });

            if (notesInput) {
                notesInput.disabled = !accepted;
                notesInput.classList.toggle('bg-white', accepted);
                notesInput.classList.toggle('bg-slate-50', !accepted);
            }
        };

        const resetMedicationRow = (row) => {
            const nameInput = row.querySelector('.med-name-input');
            const doseInput = row.querySelector('.med-dose-input');
            const reasonInput = row.querySelector('.med-reason-input');
            const notesInput = row.querySelector('.med-note-input');
            const confirmCheckbox = row.querySelector('.med-confirm-checkbox');

            if (nameInput) {
                nameInput.value = row.dataset.originalName || '';
            }
            if (doseInput) {
                doseInput.value = row.dataset.originalDosage || '';
            }
            if (reasonInput) {
                reasonInput.value = row.dataset.originalReason || '';
            }
            if (notesInput) {
                notesInput.value = '';
            }
            if (confirmCheckbox) {
                confirmCheckbox.checked = false;
            }

            if (row.getAttribute('data-manual-row') === '1') {
                row.remove();
                if (prescriptionTableBody && prescriptionTableBody.querySelectorAll('tr[data-med-row="1"]').length === 0) {
                    prescriptionTableBody.innerHTML = '<tr><td colspan="4" class="px-4 py-4 text-xs font-medium text-slate-500">No medication suggestions yet. Run AI Analyze to populate prescriptions.</td></tr>';
                }
                syncSafetyHiddenInputs();
                return;
            }

            setMedicationRowMode(row, false);
            syncSafetyHiddenInputs();
        };

        const bindMedicationTableRowEvents = () => {
            if (!prescriptionTableBody) {
                return;
            }

            prescriptionTableBody.querySelectorAll('tr[data-med-row="1"]').forEach((row) => {
                const confirmCheckbox = row.querySelector('.med-confirm-checkbox');

                confirmCheckbox?.addEventListener('change', () => {
                    if (confirmCheckbox.checked) {
                        setMedicationRowMode(row, true);
                    } else {
                        resetMedicationRow(row);
                    }

                    syncSafetyHiddenInputs();
                });

                row.querySelectorAll('.med-name-input, .med-dose-input, .med-reason-input, .med-note-input').forEach((input) => {
                    input.addEventListener('input', () => {
                        syncSafetyHiddenInputs();
                    });
                });
            });
        };

        const buildMedicationRowHtml = (parsed, isAccepted, warningBadge, isManualRow) => {
            return '<tr data-med-row="1" data-manual-row="' + (isManualRow ? '1' : '0') + '" data-original-name="' + escapeHtml(parsed.name) + '" data-original-dosage="' + escapeHtml(parsed.dosage) + '" data-original-reason="' + escapeHtml(parsed.reason) + '">'
                + '<td class="px-4 py-3 align-top">'
                + '<div class="flex items-start gap-2">'
                + '<label class="mt-1 inline-flex items-center gap-1 text-[11px] font-bold text-indigo-700"><input class="med-confirm-checkbox h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" type="checkbox" ' + (isAccepted ? 'checked' : '') + ' />Confirm</label>'
                + warningBadge
                + '<textarea rows="2" class="med-name-input whitespace-pre-wrap break-words w-full rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700" ' + (isAccepted ? '' : 'readonly') + '>' + escapeHtml(parsed.name) + '</textarea>'
                + '</div>'
                + '</td>'
                + '<td class="px-4 py-3 align-top"><textarea rows="2" class="med-dose-input whitespace-pre-wrap break-words w-full rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700" ' + (isAccepted ? '' : 'readonly') + '>' + escapeHtml(parsed.dosage) + '</textarea></td>'
                + '<td class="px-4 py-3 align-top"><textarea rows="2" class="med-reason-input whitespace-pre-wrap break-words w-full rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700" ' + (isAccepted ? '' : 'readonly') + '>' + escapeHtml(parsed.reason) + '</textarea></td>'
                + '<td class="px-4 py-3 align-top"><textarea rows="2" class="med-note-input whitespace-pre-wrap break-words w-full rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-700" placeholder="Optional note" ' + (isAccepted ? '' : 'disabled') + '></textarea></td>'
                + '</tr>';
        };

        const addManualMedicationRow = () => {
            if (!prescriptionTableBody) {
                return;
            }

            if (prescriptionTableBody.textContent.includes('No medication suggestions yet.')) {
                prescriptionTableBody.innerHTML = '';
            }

            const parsed = {
                name: '',
                dosage: '',
                reason: '',
            };

            prescriptionTableBody.insertAdjacentHTML('beforeend', buildMedicationRowHtml(parsed, true, '', true));
            const rows = prescriptionTableBody.querySelectorAll('tr[data-med-row="1"]');
            const newRow = rows[rows.length - 1];
            if (newRow) {
                setMedicationRowMode(newRow, true);
                bindMedicationTableRowEvents();
                newRow.querySelector('.med-name-input')?.focus();
            }

            syncSafetyHiddenInputs();
        };

        const renderMedicationSuggestionTable = (medicationList, allergies) => {
            if (!prescriptionTableBody) {
                return;
            }

            if (!Array.isArray(medicationList) || medicationList.length === 0) {
                prescriptionTableBody.innerHTML = '<tr><td colspan="4" class="px-4 py-4 text-xs font-medium text-slate-500">No medication suggestions yet. Run AI Analyze to populate prescriptions.</td></tr>';
                return;
            }

            const acceptedSet = new Set(clinicalSafetyState.acceptedMedications.map((item) => String(item).toLowerCase()));

            prescriptionTableBody.innerHTML = medicationList.map((medication, index) => {
                const parsed = parseMedicationSuggestion(medication);
                const lowerMedication = medication.toLowerCase();
                const matchedAllergy = allergies.find((allergy) => lowerMedication.includes(allergy));
                const warningBadge = matchedAllergy
                    ? '<span class="ml-2 rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-bold text-rose-700">Allergy Risk</span>'
                    : '';
                const isAccepted = acceptedSet.has(String(medication).toLowerCase());

                return buildMedicationRowHtml(parsed, isAccepted, warningBadge, false);
            }).join('');

            prescriptionTableBody.querySelectorAll('tr[data-med-row="1"]').forEach((row) => {
                const checked = row.querySelector('.med-confirm-checkbox')?.checked;
                setMedicationRowMode(row, Boolean(checked));
            });

            bindMedicationTableRowEvents();
            syncSafetyHiddenInputs();
        };

        const normalizeSuggestionList = (candidate) => {
            if (!candidate) {
                return [];
            }
            if (Array.isArray(candidate)) {
                return candidate
                    .map((entry) => {
                        if (typeof entry === 'string') {
                            return entry.trim();
                        }
                        if (entry && typeof entry === 'object') {
                            return String(entry.label ?? entry.name ?? entry.value ?? '').trim();
                        }
                        return '';
                    })
                    .filter(Boolean);
            }
            if (typeof candidate === 'string') {
                return candidate
                    .split(/[,\n;]+/)
                    .map((entry) => entry.trim())
                    .filter(Boolean);
            }
            return [];
        };

        const compactDiagnosisLabel = (value) => {
            const cleaned = String(value || '')
                .replace(/^\d+\.?\s*/, '')
                .replace(/^(possible|probable|likely|suspected)\s+/i, '')
                .replace(/\s*\(.*?\)\s*/g, ' ')
                .replace(/[.;:]+$/g, '')
                .replace(/\s+/g, ' ')
                .trim();

            if (!cleaned) {
                return '';
            }

            const words = cleaned.split(' ').filter(Boolean);
            return words.slice(0, 5).join(' ');
        };

        const compactMedicationLabel = (value) => {
            return String(value || '')
                .replace(/^\d+\.?\s*/, '')
                .replace(/\s*\(.*?\)\s*/g, ' ')
                .replace(/[.;:]+$/g, '')
                .replace(/\s+/g, ' ')
                .trim();
        };

        const inferSuggestionListFromText = (value) => {
            return String(value || '')
                .split(/\n|\.|;/)
                .map((line) => line.trim())
                .filter((line) => line.length > 3)
                .slice(0, 6);
        };

        const extractSuggestionPayload = (data) => {
            const soap = (data && typeof data.soap === 'object') ? data.soap : {};
            const suggestions = (data && typeof data.suggestions === 'object') ? data.suggestions : {};

            const diagnosis = normalizeSuggestionList(
                suggestions.diagnosis
                ?? data.diagnosis_suggestions
                ?? data.diagnosisSuggestions
                ?? data.diagnosis
            );

            const medications = normalizeSuggestionList(
                suggestions.medications
                ?? suggestions.meds
                ?? data.medication_suggestions
                ?? data.medicationSuggestions
                ?? data.medications
            );

            const diagnosisRaw = diagnosis.length
                ? diagnosis
                : inferSuggestionListFromText(soap.assessment ?? data.assessment ?? data.differential_diagnoses);

            const medicationsRaw = medications.length
                ? medications
                : inferSuggestionListFromText(soap.plan ?? data.plan ?? data.medication_plan);

            const diagnosisCompact = diagnosisRaw
                .map((item) => compactDiagnosisLabel(item))
                .filter(Boolean);

            const medicationsCompact = medicationsRaw
                .map((item) => compactMedicationLabel(item))
                .filter(Boolean);

            return {
                diagnosis: Array.from(new Set(diagnosisCompact)).slice(0, 8),
                medications: Array.from(new Set(medicationsCompact)).slice(0, 8),
            };
        };

        const normalizeServerAlerts = (data) => {
            const rawAlerts = data.warning_flags ?? data.warnings ?? data.alerts ?? data.clinical_alerts ?? [];
            if (Array.isArray(rawAlerts)) {
                return rawAlerts
                    .map((alert) => {
                        if (typeof alert === 'string') {
                            return alert.trim();
                        }
                        if (alert && typeof alert === 'object') {
                            return String(alert.message ?? alert.text ?? alert.label ?? '').trim();
                        }
                        return '';
                    })
                    .filter(Boolean);
            }
            if (typeof rawAlerts === 'string') {
                return [rawAlerts.trim()].filter(Boolean);
            }
            return [];
        };

        const detectContradictions = (data) => {
            const soap = (data && typeof data.soap === 'object') ? data.soap : {};
            const symptomsText = String(data.symptoms ?? data.symptom ?? document.getElementById('symptoms')?.value ?? '').toLowerCase();
            const assessmentText = String(soap.assessment ?? data.assessment ?? document.getElementById('soap_assessment')?.value ?? '').toLowerCase();
            const objectiveText = String(soap.objective ?? data.objective ?? document.getElementById('soap_objective')?.value ?? '').toLowerCase();
            const combinedClinicalText = [symptomsText, objectiveText, assessmentText].join(' ');

            const resolvedVitals = window.resolveAiVitals(data);
            const parsedTemperature = parseFloat(String(resolvedVitals.temperature || '').replace(/[^\d.]/g, ''));
            const alerts = [];

            if (symptomsText.includes('chest pain') && assessmentText.includes('normal')) {
                alerts.push('Contradiction: Symptoms mention chest pain while assessment states normal.');
            }

            if (combinedClinicalText.includes('fever') && Number.isFinite(parsedTemperature) && parsedTemperature <= 37.0) {
                alerts.push('Contradiction: Fever is mentioned but temperature is ' + parsedTemperature.toFixed(1) + '°C.');
            }

            if (Number.isFinite(parsedTemperature) && parsedTemperature >= 38 && assessmentText.includes('afebrile')) {
                alerts.push('Contradiction: Assessment says afebrile but measured temperature is elevated.');
            }

            return alerts;
        };

        const addAcceptedSuggestionToField = (value, type) => {
            const target = type === 'diagnosis'
                ? document.getElementById('soap_assessment')
                : document.getElementById('soap_plan');

            if (!target) {
                return;
            }

            const currentValue = target.value.trim();
            if (currentValue.toLowerCase().includes(value.toLowerCase())) {
                return;
            }

            target.value = currentValue ? currentValue + '\n- ' + value : '- ' + value;
            target.dispatchEvent(new Event('input', { bubbles: true }));
        };

        const setChipAcceptedState = (chip, accepted) => {
            chip.setAttribute('data-accepted', accepted ? '1' : '0');
            if (accepted) {
                chip.classList.remove('bg-white', 'border-slate-200', 'text-slate-700', 'bg-rose-50', 'border-rose-300', 'text-rose-700');
                chip.classList.add('bg-emerald-100', 'border-emerald-200', 'text-emerald-800');
            } else {
                chip.classList.remove('bg-emerald-100', 'border-emerald-200', 'text-emerald-800');
                if (chip.getAttribute('data-warning') === '1') {
                    chip.classList.add('bg-rose-50', 'border-rose-300', 'text-rose-700');
                } else {
                    chip.classList.add('bg-white', 'border-slate-200', 'text-slate-700');
                }
            }
        };

        const makeSuggestionChip = (text, type, isWarning) => {
            const chip = document.createElement('button');
            chip.type = 'button';
            chip.textContent = text;
            chip.className = 'rounded-full border px-3 py-1.5 text-xs font-bold transition-colors';
            chip.setAttribute('data-warning', isWarning ? '1' : '0');
            setChipAcceptedState(chip, false);

            chip.addEventListener('click', () => {
                const acceptedKey = type === 'diagnosis' ? 'acceptedDiagnosis' : 'acceptedMedications';
                const acceptedList = clinicalSafetyState[acceptedKey];
                const index = acceptedList.findIndex((item) => item.toLowerCase() === text.toLowerCase());

                if (index >= 0) {
                    acceptedList.splice(index, 1);
                    setChipAcceptedState(chip, false);
                } else {
                    acceptedList.push(text);
                    setChipAcceptedState(chip, true);
                    if (type === 'medication') {
                        addAcceptedSuggestionToField(text, type);
                    }
                }

                syncSafetyHiddenInputs();
            });

            return chip;
        };

        const addOtherSuggestion = (type) => {
            const input = type === 'diagnosis' ? diagnosisOtherInput : null;
            const rawValue = String(input?.value || '').trim();
            if (!rawValue) {
                return;
            }

            const suggestionKey = type === 'diagnosis' ? 'diagnosisSuggestions' : 'medicationSuggestions';
            const acceptedKey = type === 'diagnosis' ? 'acceptedDiagnosis' : 'acceptedMedications';

            const alreadyExists = clinicalSafetyState[suggestionKey].some((item) => item.toLowerCase() === rawValue.toLowerCase());
            if (!alreadyExists) {
                clinicalSafetyState[suggestionKey].push(rawValue);
            }

            const alreadyAccepted = clinicalSafetyState[acceptedKey].some((item) => item.toLowerCase() === rawValue.toLowerCase());
            if (!alreadyAccepted) {
                clinicalSafetyState[acceptedKey].push(rawValue);
                if (type === 'medication') {
                    addAcceptedSuggestionToField(rawValue, type);
                }
            }

            if (input) {
                input.value = '';
            }

            renderSuggestionChips();
            syncSafetyHiddenInputs();
        };

        const renderSuggestionChips = () => {
            if (!diagnosisChipContainer) {
                return;
            }

            diagnosisChipContainer.innerHTML = '';

            const allergies = getSelectedAllergies();
            const diagnosisList = Array.from(new Set(clinicalSafetyState.diagnosisSuggestions));
            const medicationList = Array.from(new Set(clinicalSafetyState.medicationSuggestions));

            if (diagnosisList.length === 0) {
                diagnosisChipContainer.innerHTML = '<span class="text-xs font-medium text-slate-500">No diagnosis suggestions available yet.</span>';
            } else {
                diagnosisList.forEach((diagnosis) => {
                    const chip = makeSuggestionChip(diagnosis, 'diagnosis', false);
                    if (clinicalSafetyState.acceptedDiagnosis.some((item) => item.toLowerCase() === diagnosis.toLowerCase())) {
                        setChipAcceptedState(chip, true);
                    }
                    diagnosisChipContainer.appendChild(chip);
                });
            }

            const medicationExpanded = [];
            medicationList.forEach((medication) => {
                medicationExpanded.push(medication);
                const lowerMedication = medication.toLowerCase();
                const matchedAllergy = allergies.find((allergy) => lowerMedication.includes(allergy));
                if (matchedAllergy) {
                    const alternative = medicationAlternativeMap[matchedAllergy] || 'Discuss non-' + matchedAllergy + ' alternative';
                    medicationExpanded.push(alternative + ' - 1 tablet, 2 times/day - AI alternative due to allergy');
                }
            });

            renderMedicationSuggestionTable(Array.from(new Set(medicationExpanded)), allergies);
        };

        const renderClinicalAlerts = () => {
            if (!clinicalAlertsList || !clinicalAlertCount) {
                return;
            }

            const uniqueAlerts = Array.from(new Set(clinicalSafetyState.alerts));
            clinicalSafetyState.alerts = uniqueAlerts;
            clinicalAlertCount.textContent = uniqueAlerts.length + ' ' + (uniqueAlerts.length === 1 ? 'Alert' : 'Alerts');

            if (uniqueAlerts.length === 0) {
                clinicalAlertsList.innerHTML = '<div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">No contradictions detected yet.</div>';
                return;
            }

            clinicalAlertsList.innerHTML = uniqueAlerts
                .map((alert) => '<div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">' + alert.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</div>')
                .join('');
        };

        const applyClinicalSafetyFromAi = (payload) => {
            const suggestions = extractSuggestionPayload(payload);
            clinicalSafetyState.diagnosisSuggestions = suggestions.diagnosis;
            clinicalSafetyState.medicationSuggestions = suggestions.medications;
            clinicalSafetyState.acceptedDiagnosis = clinicalSafetyState.acceptedDiagnosis.filter((accepted) =>
                clinicalSafetyState.diagnosisSuggestions.some((item) => item.toLowerCase() === accepted.toLowerCase())
            );
            clinicalSafetyState.acceptedMedications = clinicalSafetyState.acceptedMedications.filter((accepted) =>
                clinicalSafetyState.medicationSuggestions.some((item) => item.toLowerCase() === accepted.toLowerCase())
            );

            const contradictionAlerts = detectContradictions(payload);
            const serverAlerts = normalizeServerAlerts(payload);
            clinicalSafetyState.alerts = [...serverAlerts, ...contradictionAlerts];

            renderSuggestionChips();
            renderClinicalAlerts();
            syncSafetyHiddenInputs();
        };

        window.applyClinicalSafetyFromAi = applyClinicalSafetyFromAi;

        const setupVerificationModal = () => {
            if (!consultationForm || !verificationModal || !openVerificationModalBtn || !signatureCanvas) {
                return;
            }

            const context = signatureCanvas.getContext('2d');
            if (!context) {
                return;
            }

            let drawing = false;
            let hasSignature = false;
            let lastX = 0;
            let lastY = 0;

            const resizeCanvas = () => {
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                const width = signatureCanvas.clientWidth || 720;
                const height = signatureCanvas.clientHeight || 220;
                signatureCanvas.width = Math.floor(width * ratio);
                signatureCanvas.height = Math.floor(height * ratio);
                context.setTransform(ratio, 0, 0, ratio, 0, 0);
                context.lineWidth = 2;
                context.lineCap = 'round';
                context.strokeStyle = '#0f172a';
                hasSignature = false;
            };

            const getCanvasPoint = (event) => {
                const rect = signatureCanvas.getBoundingClientRect();
                const touch = event.touches && event.touches[0] ? event.touches[0] : null;
                const clientX = touch ? touch.clientX : event.clientX;
                const clientY = touch ? touch.clientY : event.clientY;
                return {
                    x: clientX - rect.left,
                    y: clientY - rect.top,
                };
            };

            const startDraw = (event) => {
                event.preventDefault();
                drawing = true;
                const point = getCanvasPoint(event);
                lastX = point.x;
                lastY = point.y;
            };

            const draw = (event) => {
                if (!drawing) {
                    return;
                }
                event.preventDefault();
                const point = getCanvasPoint(event);
                context.beginPath();
                context.moveTo(lastX, lastY);
                context.lineTo(point.x, point.y);
                context.stroke();
                lastX = point.x;
                lastY = point.y;
                hasSignature = true;
            };

            const stopDraw = () => {
                drawing = false;
            };

            const openModal = () => {
                syncSafetyHiddenInputs();
                verificationModal.classList.remove('hidden');
                requestAnimationFrame(() => {
                    resizeCanvas();
                });
            };

            const closeModal = () => {
                verificationModal.classList.add('hidden');
            };

            openVerificationModalBtn.addEventListener('click', openModal);
            verificationCloseBtn?.addEventListener('click', closeModal);
            verificationCancelBtn?.addEventListener('click', closeModal);

            signatureCanvas.addEventListener('mousedown', startDraw);
            signatureCanvas.addEventListener('mousemove', draw);
            window.addEventListener('mouseup', stopDraw);
            signatureCanvas.addEventListener('mouseleave', stopDraw);

            signatureCanvas.addEventListener('touchstart', startDraw, { passive: false });
            signatureCanvas.addEventListener('touchmove', draw, { passive: false });
            window.addEventListener('touchend', stopDraw, { passive: false });

            clearSignatureBtn?.addEventListener('click', () => {
                context.clearRect(0, 0, signatureCanvas.width, signatureCanvas.height);
                hasSignature = false;
                if (doctorSignatureDataInput) {
                    doctorSignatureDataInput.value = '';
                }
            });

            signatureCanvas.addEventListener('pointerdown', startDraw);
            signatureCanvas.addEventListener('pointermove', draw);
            window.addEventListener('pointerup', stopDraw);

            verificationSubmitBtn?.addEventListener('click', () => {
                syncSafetyHiddenInputs();
                if (clinicalSafetyState.acceptedDiagnosis.length === 0 || clinicalSafetyState.acceptedMedications.length === 0) {
                    showAiError('Please accept or enter at least one diagnosis and one medication before saving.');
                    return;
                }
                if (!declarationCheckbox?.checked) {
                    showAiError('Please confirm the declaration before saving.');
                    return;
                }
                if (!hasSignature) {
                    showAiError('Doctor signature is required before saving.');
                    return;
                }

                if (declarationConfirmedInput) {
                    declarationConfirmedInput.value = '1';
                }
                if (doctorSignatureDataInput) {
                    doctorSignatureDataInput.value = signatureCanvas.toDataURL('image/png');
                }
                syncSafetyHiddenInputs();
                closeModal();
                isVerifiedSubmission = true;
                consultationForm.submit();
            });

            consultationForm.addEventListener('submit', (event) => {
                if (isVerifiedSubmission) {
                    return;
                }

                event.preventDefault();
                openModal();
            });

            window.addEventListener('resize', resizeCanvas);
            resizeCanvas();
        };

        const filterPatients = () => {
            const query = (patientSearchInput?.value || '').trim().toLowerCase();
            let visibleCount = 0;

            patientItems.forEach((item) => {
                const patientName = item.getAttribute('data-patient-name') || '';
                const isVisible = query === '' || patientName.includes(query);
                item.classList.toggle('hidden', !isVisible);
                if (isVisible) {
                    visibleCount += 1;
                }
            });

            patientSearchEmpty?.classList.toggle('hidden', visibleCount !== 0);
        };

        const parseNumeric = (value) => {
            if (value === null || value === undefined) {
                return NaN;
            }

            const numeric = parseFloat(String(value).replace(/[^\d.-]/g, ''));
            return Number.isFinite(numeric) ? numeric : NaN;
        };

        const parseBloodPressure = (value) => {
            const match = String(value || '').match(/(\d{2,3})\s*\/\s*(\d{2,3})/);
            if (!match) {
                return null;
            }

            return {
                systolic: Number(match[1]),
                diastolic: Number(match[2]),
            };
        };

        const getSelectedPatientRadio = () => document.querySelector('input[name="patient_id"]:checked');

        const getSelectedPatientLatestVitals = () => {
            const selected = getSelectedPatientRadio();
            if (!selected) {
                return null;
            }

            return {
                bloodPressure: (selected.dataset.lastBp || '').trim(),
                heartRate: (selected.dataset.lastHr || '').trim(),
                temperature: (selected.dataset.lastTemp || '').trim(),
                date: (selected.dataset.lastVitalDate || '').trim(),
            };
        };

        const renderPatientLatestVitalsSummary = () => {
            const latest = getSelectedPatientLatestVitals();

            if (!latest || (!latest.bloodPressure && !latest.heartRate && !latest.temperature)) {
                patientLatestVitals?.classList.add('hidden');
                if (patientLatestVitalsMeta) patientLatestVitalsMeta.textContent = 'No previous vitals found.';
                if (patientLastBp) patientLastBp.textContent = 'BP: -';
                if (patientLastHr) patientLastHr.textContent = 'HR: -';
                if (patientLastTemp) patientLastTemp.textContent = 'Temp: -';
                return;
            }

            patientLatestVitals?.classList.remove('hidden');
            if (patientLatestVitalsMeta) {
                patientLatestVitalsMeta.textContent = latest.date
                    ? 'From latest consultation on ' + latest.date + '.'
                    : 'From latest recorded consultation.';
            }
            if (patientLastBp) patientLastBp.textContent = 'BP: ' + (latest.bloodPressure || '-');
            if (patientLastHr) patientLastHr.textContent = 'HR: ' + (latest.heartRate || '-');
            if (patientLastTemp) patientLastTemp.textContent = 'Temp: ' + (latest.temperature ? latest.temperature + '°C' : '-');
        };

        const prefillVitalsFromHistoryIfEmpty = () => {
            const latest = getSelectedPatientLatestVitals();
            if (!latest) {
                return;
            }

            if (bloodPressureInput && !String(bloodPressureInput.value || '').trim() && latest.bloodPressure) {
                bloodPressureInput.value = latest.bloodPressure;
                bloodPressureInput.dispatchEvent(new Event('input', { bubbles: true }));
            }

            if (heartRateInput && !String(heartRateInput.value || '').trim() && latest.heartRate) {
                heartRateInput.value = latest.heartRate;
                heartRateInput.dispatchEvent(new Event('input', { bubbles: true }));
            }

            if (temperatureInput && !String(temperatureInput.value || '').trim() && latest.temperature) {
                temperatureInput.value = latest.temperature;
                temperatureInput.dispatchEvent(new Event('input', { bubbles: true }));
            }

            if (bpField && !String(bpField.value || '').trim() && latest.bloodPressure) {
                bpField.value = latest.bloodPressure;
            }

            if (tempField && !String(tempField.value || '').trim() && latest.temperature) {
                tempField.value = latest.temperature;
            }
        };

        const renderVitalsComparison = () => {
            if (!vitalsComparisonList || !vitalsComparisonStatus || !vitalsComparisonMeta) {
                return;
            }

            const latest = getSelectedPatientLatestVitals();
            if (!latest || (!latest.bloodPressure && !latest.heartRate && !latest.temperature)) {
                vitalsComparisonMeta.textContent = 'Select a patient with history to compare previous and current vitals.';
                vitalsComparisonStatus.textContent = 'No Baseline';
                vitalsComparisonStatus.className = 'rounded-full bg-slate-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-slate-600';
                vitalsComparisonList.innerHTML = '<div class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-600">No prior vital signs available.</div>';
                return;
            }

            const currentBp = String(bloodPressureInput?.value || bpField?.value || '').trim();
            const currentHr = String(heartRateInput?.value || '').trim();
            const currentTemp = String(temperatureInput?.value || tempField?.value || '').trim();

            vitalsComparisonMeta.textContent = latest.date
                ? 'Comparing against latest recorded vitals from ' + latest.date + '.'
                : 'Comparing against latest recorded vitals.';

            const bpPrev = parseBloodPressure(latest.bloodPressure);
            const bpNow = parseBloodPressure(currentBp);
            const hrPrev = parseNumeric(latest.heartRate);
            const hrNow = parseNumeric(currentHr);
            const tempPrev = parseNumeric(latest.temperature);
            const tempNow = parseNumeric(currentTemp);

            const rows = [];
            let significantChanges = 0;

            if (bpPrev && bpNow) {
                const sysDiff = bpNow.systolic - bpPrev.systolic;
                const diaDiff = bpNow.diastolic - bpPrev.diastolic;
                const bpSignificant = Math.abs(sysDiff) >= 20 || Math.abs(diaDiff) >= 10;
                if (bpSignificant) significantChanges += 1;

                rows.push({
                    label: 'Blood Pressure',
                    previous: latest.bloodPressure,
                    current: currentBp,
                    delta: (sysDiff >= 0 ? '+' : '') + sysDiff + '/' + (diaDiff >= 0 ? '+' : '') + diaDiff,
                    significant: bpSignificant,
                });
            } else {
                rows.push({
                    label: 'Blood Pressure',
                    previous: latest.bloodPressure || '-',
                    current: currentBp || '-',
                    delta: 'n/a',
                    significant: false,
                });
            }

            if (Number.isFinite(hrPrev) && Number.isFinite(hrNow)) {
                const diff = hrNow - hrPrev;
                const significant = Math.abs(diff) >= 20;
                if (significant) significantChanges += 1;

                rows.push({
                    label: 'Heart Rate',
                    previous: String(latest.heartRate),
                    current: String(currentHr),
                    delta: (diff >= 0 ? '+' : '') + diff.toFixed(0) + ' bpm',
                    significant,
                });
            } else {
                rows.push({
                    label: 'Heart Rate',
                    previous: latest.heartRate || '-',
                    current: currentHr || '-',
                    delta: 'n/a',
                    significant: false,
                });
            }

            if (Number.isFinite(tempPrev) && Number.isFinite(tempNow)) {
                const diff = tempNow - tempPrev;
                const significant = Math.abs(diff) >= 1.0;
                if (significant) significantChanges += 1;

                rows.push({
                    label: 'Temperature',
                    previous: String(latest.temperature),
                    current: String(currentTemp),
                    delta: (diff >= 0 ? '+' : '') + diff.toFixed(1) + '°C',
                    significant,
                });
            } else {
                rows.push({
                    label: 'Temperature',
                    previous: latest.temperature || '-',
                    current: currentTemp || '-',
                    delta: 'n/a',
                    significant: false,
                });
            }

            if (significantChanges > 0) {
                vitalsComparisonStatus.textContent = significantChanges + ' Significant ' + (significantChanges === 1 ? 'Change' : 'Changes');
                vitalsComparisonStatus.className = 'rounded-full bg-amber-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-amber-700';
            } else {
                vitalsComparisonStatus.textContent = 'No Significant Change';
                vitalsComparisonStatus.className = 'rounded-full bg-emerald-100 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-700';
            }

            vitalsComparisonList.innerHTML = rows.map((row) => {
                const deltaClass = row.significant ? 'text-amber-700 bg-amber-50 border-amber-200' : 'text-slate-700 bg-white border-slate-200';
                return '<div class="rounded-xl border ' + deltaClass + ' px-3 py-2">'
                    + '<div class="flex items-center justify-between gap-2">'
                    + '<span class="font-bold">' + row.label + '</span>'
                    + '<span class="text-[11px] font-bold uppercase tracking-wider">' + row.delta + '</span>'
                    + '</div>'
                    + '<div class="mt-1 text-[11px] font-medium text-slate-600">Prev: ' + row.previous + ' | Current: ' + row.current + '</div>'
                    + '</div>';
            }).join('');
        };

        const setRecordingState = (recording, paused) => {
            if (!statusBadge || !statusText || !statusLabel || !recordingDot || !waveform || !waveformStatus || !primaryBtn || !primaryBtnText || !primaryBtnIcon) {
                return;
            }

            if (recording) {
                statusBadge.classList.remove('bg-slate-100', 'text-slate-600');
                statusBadge.classList.add('bg-rose-100', 'text-rose-700');
                recordingDot.classList.remove('bg-slate-400');
                recordingDot.classList.add('bg-rose-500');
                statusText.textContent = paused ? 'PAUSED' : 'RECORDING';
                statusLabel.textContent = paused ? 'Recording paused' : 'Recording and transcribing...';
                waveform.classList.remove('hidden');
                waveformStatus.textContent = paused ? 'Paused' : 'Recording';
                primaryBtn.classList.remove('bg-indigo-600', 'hover:bg-indigo-700', 'shadow-indigo-100');
                primaryBtn.classList.add('bg-rose-600', 'hover:bg-rose-700', 'shadow-rose-100', 'animate-pulse');
                primaryBtnText.textContent = paused ? 'Resume Recording' : 'Stop Recording';
                primaryBtnIcon.innerHTML = '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4h10v12H5z"></path></svg>';
            } else {
                statusBadge.classList.remove('bg-rose-100', 'text-rose-700');
                statusBadge.classList.add('bg-slate-100', 'text-slate-600');
                recordingDot.classList.remove('bg-rose-500');
                recordingDot.classList.add('bg-slate-400');
                statusText.textContent = 'READY';
                statusLabel.textContent = 'Ready to record';
                waveform.classList.add('hidden');
                waveformStatus.textContent = 'Recording';
                primaryBtn.classList.remove('bg-rose-600', 'hover:bg-rose-700', 'shadow-rose-100', 'animate-pulse');
                primaryBtn.classList.add('bg-indigo-600', 'hover:bg-indigo-700', 'shadow-indigo-100');
                primaryBtnText.textContent = 'Start Recording';
                primaryBtnIcon.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 1v11m0 0a3 3 0 003-3V6a3 3 0 10-6 0v3a3 3 0 003 3zm0 0v4m-4 0h8"></path></svg>';
            }
        };

        const ensureTranscriptDisplay = () => transcriptDisplay;

        const renderTranscript = (value) => {
            finalTranscript = value || '';
            const target = ensureTranscriptDisplay();
            target.value = finalTranscript;
            target.scrollTop = target.scrollHeight;
            if (transcriptField) {
                transcriptField.value = finalTranscript.trim();
            }
            updateWizardUI();
        };

        const getTranscriptText = () => {
            return (transcriptField?.value || transcriptDisplay?.value || '').trim();
        };

        const updateWizardUI = () => {
            if (stepCapture) {
                stepCapture.classList.toggle('hidden', !showStep1);
            }

            if (stepReview) {
                stepReview.classList.toggle('hidden', !showStep2);
            }

            if (nextToReviewBtn) {
                const hasTranscript = getTranscriptText() !== '';
                nextToReviewBtn.classList.toggle('hidden', !showStep1 || !hasTranscript);
            }
        };

        const goToReviewStep = async () => {
            const selectedPatient = document.querySelector('input[name="patient_id"]:checked');
            if (!selectedPatient) {
                const patientCard = document.getElementById('patient-selection-card');
                patientCard?.classList.add('ring-2', 'ring-rose-400', 'ring-offset-2');
                patientCard?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                showAiError('Please select a patient before running AI Analyze.');
                return;
            }

            if (getTranscriptText() === '') {
                showAiError('Please record or type transcript content first.');
                return;
            }

            switchToReviewStep();
            await analyzeWithAI();
        };

        const switchToReviewStep = () => {
            showStep1 = false;
            showStep2 = true;
            updateWizardUI();
        };

        const backToCaptureStep = () => {
            showStep1 = true;
            showStep2 = false;
            updateWizardUI();
        };

        window.goToReviewStep = goToReviewStep;
        window.backToCaptureStep = backToCaptureStep;
        window.switchToReviewStep = switchToReviewStep;

        const processMockAI = () => {
            const transcriptText = (transcriptDisplay?.value || '').toLowerCase();
            if (!transcriptText) {
                return;
            }

            const bpMatch = transcriptText.match(/(\d{2,3}\/\d{2,3})/);
            if (bpMatch) {
                if (bpField) bpField.value = bpMatch[0];
                if (bloodPressureInput && !bloodPressureInput.value) bloodPressureInput.value = bpMatch[0];
            }

            const tempMatch = transcriptText.match(/(\d{2}(?:\.\d)?)\s*(degree|degrees|celsius|centigrade)/);
            if (tempMatch) {
                if (tempField) tempField.value = tempMatch[1];
                if (temperatureInput && !temperatureInput.value) temperatureInput.value = tempMatch[1];
            }

            if (subjectiveBox) {
                const summary = transcriptText.length > 180 ? transcriptText.slice(0, 180).trim() + '...' : transcriptText;
                subjectiveBox.textContent = summary ? 'Patient reports: ' + summary : 'Key patient statements will appear here while the transcript builds.';
            }

            if (planBox && transcriptText.includes('prescribe')) {
                const afterPrescribe = transcriptText.split('prescribe')[1] || '';
                const plan = afterPrescribe.split('.')[0].trim();
                planBox.textContent = plan ? 'Prescribed: ' + plan : 'Suggested plan items or prescribed treatments mentioned in speech will appear here.';
            }
        };

        const stopRecorderTracks = () => {
            if (!recorderStream) {
                return;
            }
            recorderStream.getTracks().forEach((track) => track.stop());
            recorderStream = null;
        };

        const chooseMimeType = () => {
            const candidates = ['audio/webm;codecs=opus', 'audio/webm', 'audio/mp4'];
            for (const type of candidates) {
                if (window.MediaRecorder && MediaRecorder.isTypeSupported && MediaRecorder.isTypeSupported(type)) {
                    return type;
                }
            }
            return '';
        };

        const setReplayAudio = (blob, fileName) => {
            if (recordingObjectUrl) {
                URL.revokeObjectURL(recordingObjectUrl);
            }

            recordingObjectUrl = URL.createObjectURL(blob);
            audioReplayContainer?.classList.remove('hidden');
            if (recordedAudioPlayer) {
                recordedAudioPlayer.src = recordingObjectUrl;
                recordedAudioPlayer.load();
            }

            const sizeInKb = (blob.size / 1024).toFixed(1);
            if (recordedAudioMeta) {
                recordedAudioMeta.textContent = 'Recorded clip: ' + sizeInKb + ' KB (' + (blob.type || 'audio/webm') + ')';
            }
            if (downloadRecording) {
                downloadRecording.href = recordingObjectUrl;
                downloadRecording.download = fileName || 'recorded-audio.webm';
                downloadRecording.classList.remove('hidden');
            }
        };

        const setUploadStatus = (text) => {
            if (uploadTranscriptStatus) {
                uploadTranscriptStatus.textContent = text;
            }
        };

        const postGenerateSoap = window.postGenerateSoap = async (transcriptValue, patientName = '', patientContext = null) => {
            const sanitizedPayload = sanitizeData(transcriptValue);
            if (sanitizedTranscriptInput) {
                sanitizedTranscriptInput.value = sanitizedPayload;
            }
            const attemptNotes = [];

            const requestBody = {
                transcript: sanitizedPayload,
            };

            if (patientName && String(patientName).trim()) {
                requestBody.patient_name = String(patientName).trim();
            }

            if (patientContext && typeof patientContext === 'object') {
                requestBody.patient_context = patientContext;
            }

            for (const endpoint of generateSoapApiCandidates) {
                try {
                    const response = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify(requestBody),
                    });

                    const rawText = await response.text();
                    if (typeof rawText === 'string' && rawText.trim() !== '') {
                        return { response, rawText, endpoint, attempts: attemptNotes };
                    }

                    attemptNotes.push(endpoint + ' -> HTTP ' + response.status + ' empty body');
                } catch (error) {
                    attemptNotes.push(endpoint + ' -> ' + (error && error.message ? error.message : 'network error'));
                }
            }

            throw new Error('All generate-soap endpoint attempts returned empty response body. Attempts: ' + attemptNotes.join(' | '));
        };

        const postTranscribeAudio = window.postTranscribeAudio = async (file) => {
            const attemptNotes = [];

            if (!file) {
                throw new Error('Please choose an audio file first.');
            }

            // Common local PHP defaults reject files above 2MB unless php.ini is updated.
            const maxLikelyAllowedBytes = 2 * 1024 * 1024;
            if (file.size > maxLikelyAllowedBytes) {
                throw new Error('Uploaded file is large (' + (file.size / 1024 / 1024).toFixed(1) + ' MB). Current server upload limit may be 2MB. Please use a smaller file or increase PHP upload_max_filesize and post_max_size.');
            }

            for (const endpoint of transcribeAudioApiCandidates) {
                try {
                    const formData = new FormData();
                    formData.append('file', file);
                    formData.append('model', 'whisper-small');
                    formData.append('response_format', 'text');

                    const response = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        credentials: 'same-origin',
                        body: formData,
                    });

                    const rawText = await response.text();
                    if (!response.ok) {
                        let compactError = rawText || '[empty body]';
                        try {
                            const parsedError = JSON.parse(rawText || '{}');
                            const topMessage = parsedError?.message ? String(parsedError.message) : '';
                            const fileError = parsedError?.errors?.file?.[0] ? String(parsedError.errors.file[0]) : '';
                            compactError = [topMessage, fileError].filter(Boolean).join(' | ') || compactError;

                            if (response.status === 422 && /file failed to upload/i.test(fileError)) {
                                throw new Error('Audio file failed to upload. This is usually a PHP upload limit issue. Increase upload_max_filesize and post_max_size, or upload a smaller file.');
                            }
                        } catch (parseError) {
                        }

                        if (response.status === 413) {
                            throw new Error('Audio file is too large for the server request limit. Please upload a smaller file or increase server upload limits.');
                        }

                        attemptNotes.push(endpoint + ' -> HTTP ' + response.status + ' ' + compactError);
                        continue;
                    }

                    if (typeof rawText === 'string' && rawText.trim() !== '') {
                        try {
                            const parsed = JSON.parse(rawText);
                            const text = String(parsed?.text ?? parsed?.transcript ?? '').trim();
                            if (text) {
                                return text;
                            }
                        } catch (error) {
                            return rawText.trim();
                        }
                    }

                    attemptNotes.push(endpoint + ' -> empty transcription body');
                } catch (error) {
                    if (error && error.message && /upload limit|too large|failed to upload/i.test(error.message)) {
                        throw error;
                    }
                    attemptNotes.push(endpoint + ' -> ' + (error && error.message ? error.message : 'network error'));
                }
            }

            throw new Error('All transcribe-audio attempts failed. Attempts: ' + attemptNotes.join(' | '));
        };

        const setAiResultDebug = window.setAiResultDebug = (title, payload, rawText) => {
            if (!aiResultDebugBox) {
                return;
            }

            const lines = [];
            lines.push('[' + new Date().toLocaleTimeString() + '] ' + title);

            if (typeof rawText === 'string' && rawText.trim() !== '') {
                lines.push('');
                lines.push('--- RAW ---');
                lines.push(rawText);
            }

            if (payload !== undefined) {
                lines.push('');
                lines.push('--- PARSED ---');
                try {
                    lines.push(JSON.stringify(payload, null, 2));
                } catch (error) {
                    lines.push(String(payload));
                }
            }

            aiResultDebugBox.value = lines.join('\n');
            aiResultDebugBox.scrollTop = 0;
        };

        const extractSoapText = (payload) => {
            const soap = payload && payload.soap && typeof payload.soap === 'object' ? payload.soap : null;
            if (!soap) {
                return '';
            }

            return [
                ['Subjective', soap.subjective],
                ['Objective', soap.objective],
                ['Assessment', soap.assessment],
                ['Plan', soap.plan],
            ]
                .filter(([, value]) => typeof value === 'string' && value.trim() !== '')
                .map(([label, value]) => label + ':\n' + value.trim())
                .join('\n\n');
        };

        const stopListening = () => {
            if (!recognition) {
                return;
            }
            shouldKeepListening = false;
            if (!isListening) {
                return;
            }
            try {
                recognition.stop();
            } catch (error) {
            }
        };

        const startListening = () => {
            if (!recognition) {
                return;
            }
            if (!window.isSecureContext) {
                if (statusLabel) {
                    statusLabel.textContent = 'Speech recognition requires HTTPS or localhost.';
                }
                return;
            }

            shouldKeepListening = true;
            if (isListening) {
                return;
            }

            try {
                recognition.start();
            } catch (error) {
                if (!(error && error.name === 'InvalidStateError') && statusLabel) {
                    statusLabel.textContent = 'Unable to start microphone transcription.';
                }
            }
        };

        const normalizeAiValue = (value) => {
            if (value === undefined || value === null) {
                return '';
            }

            if (typeof value === 'string' || typeof value === 'number') {
                return String(value).trim();
            }

            if (typeof value === 'object') {
                if (typeof value.value === 'string' || typeof value.value === 'number') {
                    return String(value.value).trim();
                }

                if (typeof value.text === 'string' || typeof value.text === 'number') {
                    return String(value.text).trim();
                }
            }

            return '';
        };

        const extractVitalsFromText = (text) => {
            const source = typeof text === 'string' ? text : '';
            if (!source.trim()) {
                return {
                    bloodPressure: '',
                    heartRate: '',
                    temperature: '',
                };
            }

            const bloodPressureMatch = source.match(/(?:blood\s*pressure|bp)\s*[:=-]?\s*(\d{2,3}\s*\/\s*\d{2,3}(?:\s*mmhg)?)/i)
                || source.match(/(\d{2,3}\s*\/\s*\d{2,3}(?:\s*mmhg)?)/i);

            const heartRateMatch = source.match(/(?:heart\s*rate|hr|pulse)\s*[:=-]?\s*(\d{2,3}(?:\.\d+)?)\s*(?:bpm|beats\s*\/?\s*min(?:ute)?|\/min)?/i)
                || source.match(/(\d{2,3}(?:\.\d+)?)\s*(?:bpm|beats\s*\/?\s*min(?:ute)?)/i);

            const temperatureMatch = source.match(/(?:temperature|temp|t)\s*[:=-]?\s*(\d{2,3}(?:\.\d+)?)\s*(?:°\s*[CF]|deg(?:ree)?s?\s*[CF]?|celsius|fahrenheit|[CF])?/i)
                || source.match(/(\d{2,3}(?:\.\d+)?)\s*(?:°\s*[CF]|deg(?:ree)?s?\s*[CF]?|celsius|fahrenheit)/i);

            const bloodPressure = bloodPressureMatch ? bloodPressureMatch[1].replace(/\s+/g, ' ').trim() : '';
            const heartRate = heartRateMatch ? heartRateMatch[1].trim() : '';
            const temperature = temperatureMatch ? temperatureMatch[1].trim() : '';

            return {
                bloodPressure,
                heartRate,
                temperature,
            };
        };

        const resolveAiVitals = window.resolveAiVitals = (data) => {
            const vitals = (data && typeof data.vitals === 'object') ? data.vitals : {};
            const soap = (data && typeof data.soap === 'object') ? data.soap : {};
            const objectiveText = normalizeAiValue(soap.objective ?? data.objective ?? data.soap_objective);
            const fallbackFromObjective = extractVitalsFromText(objectiveText);

            const bloodPressure = normalizeAiValue(
                vitals.blood_pressure ?? vitals.bloodPressure ?? vitals['blood pressure'] ?? vitals.bp ??
                data.blood_pressure ?? data.bloodPressure
            ) || fallbackFromObjective.bloodPressure;

            const heartRate = normalizeAiValue(
                vitals.heart_rate ?? vitals.heartRate ?? vitals['heart rate'] ?? vitals.hr ??
                data.heart_rate ?? data.heartRate ?? data.hr
            ) || fallbackFromObjective.heartRate;

            const temperature = normalizeAiValue(
                vitals.temperature ?? vitals.temp ?? vitals.body_temperature ?? vitals['body temperature'] ??
                data.temperature ?? data.temp ?? data.body_temperature
            ) || fallbackFromObjective.temperature;

            return {
                bloodPressure,
                heartRate,
                temperature,
            };
        };

        const fillSoapFields = (data) => {
            console.log('DEBUG fillSoapFields received:', data);

            const soap = data.soap || {};
            const resolvedVitals = resolveAiVitals(data);
            const mapping = {
                'soap_subjective': soap.subjective,
                'soap_objective': soap.objective,
                'soap_assessment': soap.assessment,
                'soap_plan': soap.plan,
                'chief_complaint': data.chief_complaint || data.chiefComplaint,
                'symptoms': data.symptoms || data.symptom,
                'doctor_notes': data.doctor_notes || data.summary,
                'blood_pressure': resolvedVitals.bloodPressure,
                'heart_rate': resolvedVitals.heartRate,
                'temperature': resolvedVitals.temperature,
            };

            Object.keys(mapping).forEach((id) => {
                const el = document.getElementById(id);
                const value = mapping[id];

                if (!el) {
                    console.error('ID Error: Element with ID "' + id + '" not found in HTML.');
                    return;
                }

                if (value !== undefined && value !== null && value !== '') {
                    el.value = value;
                    el.dispatchEvent(new Event('input', { bubbles: true }));
                }
            });

            if (bpField && resolvedVitals.bloodPressure) {
                bpField.value = resolvedVitals.bloodPressure;
            }
            if (tempField && resolvedVitals.temperature) {
                tempField.value = resolvedVitals.temperature;
            }

            renderVitalsComparison();

            const summaryText = data.doctor_notes || data.summary || extractSoapText(data);
            if (manualNotesTextarea && summaryText) {
                manualNotesTextarea.value = summaryText;
            }
        };

        window.fillSoapFields = fillSoapFields;

        const generateSoapFromTranscript = async () => {
            if (!finalTranscript.trim()) {
                if (statusLabel) statusLabel.textContent = 'No speech transcript yet. Speak first, then stop recording.';
                return;
            }

            if (statusLabel) statusLabel.textContent = 'Sending transcript to AI...';
            showAiOverlay('Reading recorded transcript\u2026', 15);

            try {
                setTimeout(() => updateAiOverlay('Sending to AI model\u2026', 35), 600);
                setTimeout(() => updateAiOverlay('Generating SOAP note\u2026', 60), 1800);
                setTimeout(() => updateAiOverlay('Parsing AI response\u2026', 85), 3200);

                const soapRequest = await window.postGenerateSoap(finalTranscript.trim());
                const response = soapRequest.response;
                const rawText = soapRequest.rawText;

                updateAiOverlay('Filling form fields\u2026', 95);

                let payload = {};
                try {
                    payload = JSON.parse(rawText);
                } catch (e) {
                    const match = (rawText || '').match(/\{[\s\S]*\}/);
                    if (match) {
                        try {
                            payload = JSON.parse(match[0]);
                        } catch (nestedParseError) {
                        }
                    }

                    if (!payload || Object.keys(payload).length === 0) {
                        const preview = (rawText || '').slice(0, 220);
                        throw new Error('Server returned invalid JSON. Preview: ' + (preview || '[empty body]'));
                    }
                }
                if (!response.ok) throw new Error(payload.message || 'SOAP generation failed.');
                if (!payload || typeof payload !== 'object' || Object.keys(payload).length === 0) {
                    const preview = (rawText || '').slice(0, 220);
                    throw new Error('Server returned empty JSON object. Preview: ' + (preview || '[empty body]'));
                }

                console.log('AI Result (auto transcript flow):', payload);
                setAiResultDebug('Auto transcript flow result', payload, rawText);

                fillSoapFields(payload);
                applyClinicalSafetyFromAi(payload);
                switchToReviewStep();
                hideAiOverlay();
                if (statusLabel) statusLabel.textContent = 'SOAP note generated from live speech transcript.';
                showAiToast('\u2728 AI filled SOAP fields from your recording.');
            } catch (err) {
                showAiError(err.message);
                if (statusLabel) statusLabel.textContent = 'AI processing failed. ' + err.message;
            }
        };

        const startRecording = async () => {
            if (isRecording) {
                return;
            }

            ensureTranscriptDisplay();
            renderTranscript('');
            recordedChunks = [];

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                if (statusLabel) {
                    statusLabel.textContent = 'Microphone API is not supported in this browser.';
                }
                return;
            }

            try {
                recorderStream = await navigator.mediaDevices.getUserMedia({ audio: true });
                const mimeType = chooseMimeType();
                mediaRecorder = mimeType ? new MediaRecorder(recorderStream, { mimeType }) : new MediaRecorder(recorderStream);

                mediaRecorder.ondataavailable = (event) => {
                    if (event.data && event.data.size > 0) {
                        recordedChunks.push(event.data);
                    }
                };

                mediaRecorder.onerror = () => {
                    if (statusLabel) {
                        statusLabel.textContent = 'Recorder error. Please try again.';
                    }
                };

                mediaRecorder.onstop = async () => {
                    stopRecorderTracks();

                    const blobType = mediaRecorder.mimeType || mimeType || 'audio/webm';
                    const audioBlob = new Blob(recordedChunks, { type: blobType });

                    if (!audioBlob || audioBlob.size === 0) {
                        if (statusLabel) {
                            statusLabel.textContent = 'No audio captured. Please try again and speak clearly.';
                        }
                        return;
                    }

                    setReplayAudio(audioBlob, 'consultation-recording.webm');

                    try {
                        await generateSoapFromTranscript();
                    } catch (error) {
                        if (statusLabel) {
                            statusLabel.textContent = 'Audio saved. ' + (error && error.message ? error.message : 'Backend processing failed.');
                        }
                    }
                };

                mediaRecorder.start(250);
            } catch (error) {
                stopRecorderTracks();
                if (statusLabel) {
                    statusLabel.textContent = 'Microphone permission denied or unavailable.';
                }
                return;
            }

            isRecording = true;
            isPaused = false;
            setRecordingState(true, false);
            startListening();
        };

        const stopRecording = () => {
            if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                try {
                    mediaRecorder.requestData();
                } catch (error) {
                }
                mediaRecorder.stop();
            } else {
                stopRecorderTracks();
            }

            stopListening();
            isRecording = false;
            isPaused = false;
            setRecordingState(false, false);
        };

        if (recognition) {
            recognition.continuous = true;
            recognition.interimResults = true;
            recognition.lang = 'en-US';
            recognition.maxAlternatives = 1;

            recognition.onresult = (event) => {
                let interimTranscript = '';
                for (let index = event.resultIndex; index < event.results.length; ++index) {
                    if (event.results[index].isFinal) {
                        finalTranscript += event.results[index][0].transcript + ' ';
                    } else {
                        interimTranscript += event.results[index][0].transcript;
                    }
                }

                const fullTranscript = (finalTranscript + interimTranscript).trim();
                const target = ensureTranscriptDisplay();
                target.value = fullTranscript;
                target.scrollTop = target.scrollHeight;
                if (transcriptField) {
                    transcriptField.value = fullTranscript;
                }
                processMockAI();
                updateWizardUI();
            };

            recognition.onstart = () => {
                isListening = true;
                if (isRecording && !isPaused && statusLabel) {
                    statusLabel.textContent = 'Recording and transcribing...';
                }
            };

            recognition.onend = () => {
                isListening = false;
                if (shouldKeepListening && isRecording) {
                    try {
                        recognition.start();
                    } catch (error) {
                    }
                }
            };

            recognition.onerror = (event) => {
                if (event.error === 'not-allowed' || event.error === 'service-not-allowed') {
                    shouldKeepListening = false;
                    if (statusLabel) {
                        statusLabel.textContent = 'Microphone permission denied for live transcription.';
                    }
                }
            };
        } else if (statusLabel) {
            statusLabel.textContent = 'Speech transcription is not supported in this browser, but audio recording still works.';
        }

        audioUploadInput?.addEventListener('change', async (event) => {
            const file = event.target.files && event.target.files[0] ? event.target.files[0] : null;

            if (!file) {
                if (uploadFileName) {
                    uploadFileName.textContent = 'No file selected.';
                }
                setUploadStatus('Upload transcript: idle');
                return;
            }

            if (uploadFileName) {
                uploadFileName.textContent = 'Selected: ' + file.name;
            }

            if (uploadedAudioUrl) {
                URL.revokeObjectURL(uploadedAudioUrl);
            }
            uploadedAudioUrl = URL.createObjectURL(file);
            audioReplayContainer?.classList.remove('hidden');
            if (recordedAudioPlayer) {
                recordedAudioPlayer.src = uploadedAudioUrl;
                recordedAudioPlayer.load();
            }

            const sizeInKb = (file.size / 1024).toFixed(1);
            if (recordedAudioMeta) {
                recordedAudioMeta.textContent = 'Uploaded clip: ' + sizeInKb + ' KB (' + (file.type || 'audio/*') + ')';
            }
            if (downloadRecording) {
                downloadRecording.href = uploadedAudioUrl;
                downloadRecording.download = file.name;
                downloadRecording.classList.remove('hidden');
            }

            setUploadStatus('Upload transcript: transcribing audio...');

            try {
                const transcribedText = await window.postTranscribeAudio(file);
                const current = getTranscriptText();
                const merged = current ? (current + '\n' + transcribedText).trim() : transcribedText;
                renderTranscript(merged);
                processMockAI();
                setUploadStatus('Upload transcript: completed.');
                showAiToast('Audio transcribed and added to transcript.');
            } catch (error) {
                setUploadStatus('Upload transcript: failed.');
                showAiError(error && error.message ? error.message : 'Audio transcription failed.');
            }
        });

        bpField?.addEventListener('input', () => {
            if (bloodPressureInput) {
                bloodPressureInput.value = bpField.value;
            }
        });

        tempField?.addEventListener('input', () => {
            if (temperatureInput) {
                temperatureInput.value = tempField.value;
            }
        });

        bloodPressureInput?.addEventListener('input', () => {
            if (bpField) {
                bpField.value = bloodPressureInput.value;
            }
            renderVitalsComparison();
        });

        temperatureInput?.addEventListener('input', () => {
            if (tempField) {
                tempField.value = temperatureInput.value;
            }
            renderVitalsComparison();
        });

        heartRateInput?.addEventListener('input', renderVitalsComparison);

        patientSearchInput?.addEventListener('input', filterPatients);

        diagnosisOtherAddBtn?.addEventListener('click', () => addOtherSuggestion('diagnosis'));
        prescriptionAddRowBtn?.addEventListener('click', addManualMedicationRow);
        diagnosisOtherInput?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                addOtherSuggestion('diagnosis');
            }
        });

        const bindPatientRadio = (radio) => {
            radio.addEventListener('change', () => {
                document.getElementById('patient-selection-card')?.classList.remove('ring-2', 'ring-rose-400', 'ring-offset-2');
                renderPatientLatestVitalsSummary();
                prefillVitalsFromHistoryIfEmpty();
                renderVitalsComparison();
                renderSuggestionChips();
                syncSafetyHiddenInputs();
            });
        };

        document.querySelectorAll('input[name="patient_id"]').forEach(bindPatientRadio);

        addPatientForm?.addEventListener('submit', async (event) => {
            event.preventDefault();

            const name = String(addPatientNameInput?.value || '').trim();
            const dob = String(addPatientDobInput?.value || '').trim();
            const gender = String(addPatientGenderInput?.value || '').trim();
            const contact = String(addPatientContactInput?.value || '').trim();

            addPatientError?.classList.add('hidden');
            if (addPatientError) {
                addPatientError.textContent = '';
            }

            if (!name || !dob || !gender) {
                if (addPatientError) {
                    addPatientError.textContent = 'Name, date of birth, and gender are required.';
                    addPatientError.classList.remove('hidden');
                }
                return;
            }

            if (addPatientSubmitBtn) {
                addPatientSubmitBtn.disabled = true;
                addPatientSubmitBtn.classList.add('opacity-70', 'cursor-wait');
            }

            try {
                let response = null;

                for (const endpoint of patientApiCandidates) {
                    const attempted = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                        },
                        body: JSON.stringify({
                            name,
                            dob,
                            gender,
                            contact,
                        }),
                    });

                    if (attempted.status === 404) {
                        continue;
                    }

                    response = attempted;
                    break;
                }

                if (!response) {
                    throw new Error('Patient API endpoint not reachable.');
                }

                const payload = await response.json().catch(() => ({}));

                if (!response.ok) {
                    const validationMessage = payload?.message
                        || Object.values(payload?.errors || {}).flat().join(' ')
                        || 'Unable to add patient.';
                    throw new Error(validationMessage);
                }

                const createdId = Number(payload?.id);
                if (!createdId) {
                    throw new Error('Patient created but no ID was returned.');
                }

                const initials = name
                    .split(/\s+/)
                    .filter(Boolean)
                    .map((part) => part.slice(0, 1).toUpperCase())
                    .join('')
                    .slice(0, 3);

                const safeName = name.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
                const patientItem = document.createElement('label');
                patientItem.className = 'relative';
                patientItem.setAttribute('data-patient-item', '');
                patientItem.setAttribute('data-patient-name', name.toLowerCase());
                patientItem.innerHTML = `
                    <input
                        type="radio"
                        name="patient_id"
                        value="${createdId}"
                        data-patient-name="${safeName}"
                        data-patient-allergies=""
                        data-blood-type=""
                        data-height-cm=""
                        data-weight-kg=""
                        data-bmi=""
                        data-last-bp=""
                        data-last-hr=""
                        data-last-temp=""
                        data-last-vital-date=""
                        class="sr-only peer"
                    />
                    <div class="p-4 bg-white border-2 border-slate-100 rounded-2xl cursor-pointer peer-checked:border-indigo-500 peer-checked:bg-indigo-50 transition-all hover:shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 font-bold text-sm">${initials || 'P'}</div>
                            <div>
                                <div class="font-bold text-slate-900 text-sm">${safeName}</div>
                                <div class="text-xs text-slate-500">ID: #${String(createdId).padStart(4, '0')}</div>
                            </div>
                        </div>
                    </div>
                `;

                document.getElementById('patient-list')?.appendChild(patientItem);
                patientItems.push(patientItem);
                filterPatients();

                const newRadio = patientItem.querySelector('input[name="patient_id"]');
                if (newRadio) {
                    bindPatientRadio(newRadio);
                    newRadio.checked = true;
                    newRadio.dispatchEvent(new Event('change', { bubbles: true }));
                }

                addPatientForm.reset();
                addPatientModal?.classList.add('hidden');
                showAiToast('Patient added successfully.');
            } catch (error) {
                if (addPatientError) {
                    addPatientError.textContent = error && error.message ? error.message : 'Unable to add patient.';
                    addPatientError.classList.remove('hidden');
                }
            } finally {
                if (addPatientSubmitBtn) {
                    addPatientSubmitBtn.disabled = false;
                    addPatientSubmitBtn.classList.remove('opacity-70', 'cursor-wait');
                }
            }
        });

        primaryBtn?.addEventListener('click', () => {
            if (isRecording) {
                stopRecording();
                return;
            }

            startRecording();
        });

        filterPatients();
        renderPatientLatestVitalsSummary();
        prefillVitalsFromHistoryIfEmpty();
        renderVitalsComparison();
        ensureTranscriptDisplay();
        updateWizardUI();
        syncSafetyHiddenInputs();
        renderSuggestionChips();
        renderClinicalAlerts();
        setupVerificationModal();
    });

    function showAiOverlay(step, progress) {
        document.getElementById('ai-loading-overlay').classList.remove('hidden');
        document.getElementById('ai-loading-step').textContent = step;
        document.getElementById('ai-loading-bar').style.width = progress + '%';
    }
    function updateAiOverlay(step, progress) {
        document.getElementById('ai-loading-step').textContent = step;
        document.getElementById('ai-loading-bar').style.width = progress + '%';
    }
    function hideAiOverlay() {
        document.getElementById('ai-loading-overlay').classList.add('hidden');
    }
    function showAiToast(msg) {
        const toast = document.getElementById('ai-success-toast');
        document.getElementById('ai-success-msg').textContent = msg || 'Done!';
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 5000);
    }
    function showAiError(msg) {
        hideAiOverlay();
        const toast = document.getElementById('ai-success-toast');
        toast.classList.remove('bg-emerald-600');
        toast.classList.add('bg-rose-600');
        document.getElementById('ai-success-msg').textContent = '\u26a0 ' + msg;
        toast.classList.remove('hidden');
        setTimeout(() => { toast.classList.add('hidden'); toast.classList.remove('bg-rose-600'); toast.classList.add('bg-emerald-600'); }, 6000);
    }

    async function analyzeWithAI() {
        const btn = document.getElementById('ai-analyze-btn');
        const btnText = document.getElementById('ai-analyze-btn-text');
        const btnIcon = document.getElementById('ai-analyze-icon');
        const selectedPatient = document.querySelector('input[name="patient_id"]:checked');
        const patientCard = document.getElementById('patient-selection-card');

        if (!selectedPatient) {
            patientCard?.classList.add('ring-2', 'ring-rose-400', 'ring-offset-2');
            patientCard?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            showAiError('Please select a patient before running AI Analyze.');
            return;
        }

        patientCard?.classList.remove('ring-2', 'ring-rose-400', 'ring-offset-2');

        const transcript = document.getElementById('consultation_transcript')?.value?.trim()
            ?? document.getElementById('transcript-display')?.value?.trim()
            ?? '';
        const chiefComplaint = document.getElementById('chief_complaint')?.value?.trim() ?? '';
        const symptoms = document.getElementById('symptoms')?.value?.trim() ?? '';
        const doctorNotes = document.getElementById('doctor_notes')?.value?.trim() ?? '';
        const manualNotes = document.getElementById('manualNotesTextarea')?.value?.trim() ?? '';

        const combined = [
            transcript && ('Transcript: ' + transcript),
            chiefComplaint && ('Chief complaint: ' + chiefComplaint),
            symptoms && ('Symptoms: ' + symptoms),
            doctorNotes && ('Doctor notes: ' + doctorNotes),
            manualNotes && ('AI findings summary: ' + manualNotes),
        ].filter(Boolean).join('\n');

        const sanitizedCombined = window.sanitizeData(combined);

        if (!combined) {
            showAiError('Please record, type, or provide consultation context before analyzing.');
            return;
        }

        btn.disabled = true;
        btn.classList.add('opacity-70', 'cursor-wait');
        if (btnText) {
            btnText.textContent = 'Generating SOAP...';
        }
        if (btnIcon) {
            btnIcon.innerHTML = '<svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path></svg>';
        }
        showAiOverlay('Reading consultation data…', 15);

        try {
            const parseNestedAiPayload = (payload) => {
                if (!payload || !payload.choices?.[0]?.message?.content) {
                    return payload;
                }

                const content = payload.choices[0].message.content;
                if (typeof content !== 'string') {
                    return payload;
                }

                const trimmed = content.trim();
                try {
                    return JSON.parse(trimmed);
                } catch (error) {
                    const match = trimmed.match(/\{[\s\S]*\}/);
                    if (match) {
                        try {
                            return JSON.parse(match[0]);
                        } catch (nestedError) {
                        }
                    }
                    return payload;
                }
            };

            setTimeout(() => updateAiOverlay('Sending to AI model…', 35), 600);
            setTimeout(() => updateAiOverlay('Generating SOAP note…', 60), 1800);
            setTimeout(() => updateAiOverlay('Parsing AI response…', 85), 3200);

            const selectedPatientName = String(selectedPatient.dataset.patientName || '').trim();
            const latestVitals = {
                bloodPressure: String(selectedPatient.dataset.lastBp || '').trim(),
                heartRate: String(selectedPatient.dataset.lastHr || '').trim(),
                temperature: String(selectedPatient.dataset.lastTemp || '').trim(),
            };
            const patientContext = {
                allergies: String(selectedPatient.dataset.patientAllergies || '').trim(),
                blood_type: String(selectedPatient.dataset.bloodType || '').trim(),
                height_cm: String(selectedPatient.dataset.heightCm || '').trim(),
                weight_kg: String(selectedPatient.dataset.weightKg || '').trim(),
                bmi: String(selectedPatient.dataset.bmi || '').trim(),
                latest_vitals: {
                    blood_pressure: String(latestVitals.bloodPressure || '').trim(),
                    heart_rate: String(latestVitals.heartRate || '').trim(),
                    temperature: String(latestVitals.temperature || '').trim(),
                },
            };

            const soapRequest = await window.postGenerateSoap(sanitizedCombined, selectedPatientName, patientContext);
            const res = soapRequest.response;
            const rawText = soapRequest.rawText;

            updateAiOverlay('Filling form fields…', 95);
            console.log('DEBUG: Raw Response from Server:', rawText);

            let data = {};
            try {
                data = JSON.parse(rawText);
            } catch (e) {
                const match = (rawText || '').match(/\{[\s\S]*\}/);
                if (match) {
                    try {
                        data = JSON.parse(match[0]);
                    } catch (nestedParseError) {
                    }
                }

                if (!data || Object.keys(data).length === 0) {
                    const preview = (rawText || '').slice(0, 220);
                    throw new Error('Server returned invalid JSON. Preview: ' + (preview || '[empty body]'));
                }
            }
            if (!res.ok) throw new Error(data.message ?? 'SOAP generation failed.');
            if (!data || typeof data !== 'object' || Object.keys(data).length === 0) {
                const preview = (rawText || '').slice(0, 220);
                throw new Error('Server returned empty JSON object. Preview: ' + (preview || '[empty body]'));
            }

            const finalData = data.soap ? data : parseNestedAiPayload(data);
            if (!finalData || typeof finalData !== 'object' || Object.keys(finalData).length === 0) {
                const preview = (rawText || '').slice(0, 220);
                throw new Error('AI payload could not be parsed into usable JSON. Preview: ' + (preview || '[empty body]'));
            }
            console.log('AI Result (manual analyze flow):', finalData);
            setAiResultDebug('Manual analyze flow result', finalData, rawText);

            let filled = [];
            const resolvedVitals = window.resolveAiVitals(finalData);
            fillSoapFields(finalData);
            if (typeof window.applyClinicalSafetyFromAi === 'function') {
                window.applyClinicalSafetyFromAi(finalData);
            }
            if (typeof window.switchToReviewStep === 'function') {
                window.switchToReviewStep();
            }
            if (finalData.soap?.subjective) filled.push('Subjective');
            if (finalData.soap?.objective) filled.push('Objective');
            if (finalData.soap?.assessment) filled.push('Assessment');
            if (finalData.soap?.plan) filled.push('Plan');
            if (finalData.chief_complaint || finalData.chiefComplaint) filled.push('Chief Complaint');
            if (finalData.symptoms || finalData.symptom) filled.push('Symptoms');
            if (finalData.doctor_notes || finalData.summary) filled.push('Doctor Notes');
            if (resolvedVitals.bloodPressure) filled.push('BP');
            if (resolvedVitals.heartRate) filled.push('HR');
            if (resolvedVitals.temperature) filled.push('Temp');

            hideAiOverlay();
            showAiToast('\u2728 AI filled: ' + (filled.length ? filled.join(', ') : 'SOAP fields') + '.');
        } catch (err) {
            showAiError(err.message);
        } finally {
            btn.disabled = false;
            btn.classList.remove('opacity-70', 'cursor-wait');
            if (btnText) {
                btnText.textContent = 'AI Analyze';
            }
            if (btnIcon) {
                btnIcon.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>';
            }
        }
    }
    </script>
    @endpush
>>>>>>> Stashed changes
