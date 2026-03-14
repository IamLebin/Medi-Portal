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
            <input type="hidden" name="transcript" id="consultation_transcript" />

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
                        id="patient_search"
                        placeholder="Search patients by name..."
                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none shadow-sm"
                        name="patient_search"
                    />
                </div>

                <div id="patient-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($patients ?? [] as $patient)
                        <label class="relative" data-patient-item data-patient-name="{{ strtolower($patient['name']) }}" data-patient-display-name="{{ $patient['name'] }}">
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

                <div id="patient-search-empty" class="hidden rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-5 py-6 text-center">
                    <p class="text-sm font-medium text-slate-600">No patients found.</p>
                    <button
                        type="button"
                        onclick="document.getElementById('add-patient-modal').classList.remove('hidden')"
                        class="mt-3 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition-all"
                    >
                        Add New Patient
                    </button>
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
                                <h3 class="text-xl font-bold text-slate-900 tracking-tight">AI Findings Summary</h3>
                                <p class="text-sm text-slate-500 mt-1">Generated from the transcript after AI analysis.</p>
                            </div>
                            <span class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-xl font-bold text-sm border border-indigo-100">AI Only</span>
                        </div>
                        <textarea id="manualNotesTextarea" readonly class="w-full min-h-[12rem] px-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl text-sm text-slate-700 outline-none resize-none cursor-default" placeholder="AI will summarize the consultation here after transcript analysis."></textarea>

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
                                <div class="text-2xl font-bold text-slate-900"><span id="bp-field">--</span> <span class="text-xs font-semibold text-slate-500">mmHg</span></div>
                            </div>

                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Temperature</span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Parsed</span>
                                </div>
                                <div class="text-2xl font-bold text-slate-900"><span id="temp-field">--</span> <span class="text-xs font-semibold text-slate-500">°C</span></div>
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

            <!-- Clinical Notes -->
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900 tracking-tight">Clinical Notes</h3>
                        <p class="text-sm text-slate-500 mt-1">These fields are generated by AI from the live transcript.</p>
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
                                class="w-full px-4 py-3 bg-slate-50/50 border border-slate-100 rounded-xl text-sm text-slate-700 outline-none resize-none"
                                placeholder="AI will extract the chief complaint from the transcript..."
                            ></textarea>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700">Symptoms</label>
                            <textarea
                                name="symptoms"
                                    id="symptoms"
                                rows="4"
                                class="w-full px-4 py-3 bg-slate-50/50 border border-slate-100 rounded-xl text-sm text-slate-700 outline-none resize-none"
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
                                class="w-full px-4 py-3 bg-slate-50/50 border border-slate-100 rounded-xl text-sm text-slate-700 outline-none resize-none"
                                placeholder="AI will generate doctor notes from the transcript..."
                            ></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vitals -->
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
                <div>
                    <h3 class="text-xl font-bold text-slate-900 tracking-tight">Vital Signs</h3>
                    <p class="text-sm text-slate-500 mt-1">Auto-detected or inferred by AI from the transcript.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Blood Pressure</label>
                        <input
                            type="text"
                            name="blood_pressure"
                            id="blood_pressure"
                            class="w-full px-4 py-3 bg-slate-50/50 border border-slate-100 rounded-xl text-sm text-slate-700 outline-none"
                            placeholder="AI-generated"
                        />
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Heart Rate</label>
                        <input
                            type="number"
                            name="heart_rate"
                            id="heart_rate"
                            class="w-full px-4 py-3 bg-slate-50/50 border border-slate-100 rounded-xl text-sm text-slate-700 outline-none"
                            placeholder="AI-generated"
                        />
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Temperature</label>
                        <input
                            type="number"
                            step="0.1"
                            name="temperature"
                            id="temperature"
                            class="w-full px-4 py-3 bg-slate-50/50 border border-slate-100 rounded-xl text-sm text-slate-700 outline-none"
                            placeholder="AI-generated"
                        />
                    </div>
                </div>
            </div>

            <!-- SOAP Notes -->
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
                <div>
                    <h3 class="text-xl font-bold text-slate-900 tracking-tight">SOAP Notes</h3>
                    <p class="text-sm text-slate-500 mt-1">Generated entirely by AI from the transcript.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700">Subjective</label>
                            <textarea
                                name="subjective"
                                    id="soap_subjective"
                                rows="4"
                                class="w-full px-4 py-3 bg-slate-50/50 border border-slate-100 rounded-xl text-sm text-slate-700 outline-none resize-none"
                                placeholder="AI-generated subjective findings..."
                            ></textarea>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700">Objective</label>
                            <textarea
                                name="objective"
                                    id="soap_objective"
                                rows="4"
                                class="w-full px-4 py-3 bg-slate-50/50 border border-slate-100 rounded-xl text-sm text-slate-700 outline-none resize-none"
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
                                class="w-full px-4 py-3 bg-slate-50/50 border border-slate-100 rounded-xl text-sm text-slate-700 outline-none resize-none"
                                placeholder="AI-generated assessment..."
                            ></textarea>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700">Plan</label>
                            <textarea
                                name="plan"
                                    id="soap_plan"
                                rows="4"
                                class="w-full px-4 py-3 bg-slate-50/50 border border-slate-100 rounded-xl text-sm text-slate-700 outline-none resize-none"
                                placeholder="AI-generated plan..."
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

                <form method="POST" action="{{ route('patients.store') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Full Name</label>
                        <input
                            type="text"
                            name="name"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                            placeholder="Enter patient name"
                            required
                        />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700">Date of Birth</label>
                            <input
                                type="date"
                                name="dob"
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                            />
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700">Gender</label>
                            <select name="gender" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none" required>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">IC Number</label>
                        <input
                            type="text"
                            name="ic_number"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                            placeholder="e.g. 901234-56-7890"
                        />
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Phone Number</label>
                        <input
                            type="tel"
                            name="contact"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                            placeholder="e.g. +60 12-345 6789"
                            required
                        />
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Allergies</label>
                        <input
                            type="text"
                            name="allergies"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                            placeholder="Optional"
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
        const shouldOpenAddPatientModal = @json(request()->boolean('open_add_patient'));
        const addPatientModal = document.getElementById('add-patient-modal');

        if (shouldOpenAddPatientModal && addPatientModal) {
            addPatientModal.classList.remove('hidden');
        }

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
        const subjectiveBox = document.getElementById('subjective-box');
        const planBox = document.getElementById('plan-box');
        const bloodPressureInput = document.getElementById('blood_pressure');
        const temperatureInput = document.getElementById('temperature');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
        const appBasePath = "{{ request()->getBasePath() }}";
        const generateSoapApiUrl = window.generateSoapApiUrl = (appBasePath ? appBasePath : '') + '/api/generate-soap';
        const generateSoapApiCandidates = window.generateSoapApiCandidates = Array.from(new Set([
            generateSoapApiUrl,
            '/api/generate-soap',
            '/index.php/api/generate-soap',
            'api/generate-soap',
        ]));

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
            });
        }
        let recordingObjectUrl = null;
        let uploadedAudioUrl = null;
        let isRecording = false;
        let isPaused = false;
        let isListening = false;
        let shouldKeepListening = false;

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
        };

        const processMockAI = () => {
            const transcriptText = (transcriptDisplay?.value || '').toLowerCase();
            if (!transcriptText) {
                return;
            }

            const bpMatch = transcriptText.match(/(\d{2,3}\/\d{2,3})/);
            if (bpMatch) {
                if (bpField) bpField.textContent = bpMatch[0];
                if (bloodPressureInput && !bloodPressureInput.value) bloodPressureInput.value = bpMatch[0];
            }

            const tempMatch = transcriptText.match(/(\d{2}(?:\.\d)?)\s*(degree|degrees|celsius|centigrade)/);
            if (tempMatch) {
                if (tempField) tempField.textContent = tempMatch[1];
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

        const getSelectedPatientName = () => {
            const selected = document.querySelector('input[name="patient_id"]:checked');
            const patientCard = selected ? selected.closest('[data-patient-item]') : null;

            return patientCard?.getAttribute('data-patient-display-name') || '';
        };

        const postGenerateSoap = window.postGenerateSoap = async (transcriptValue) => {
            const attemptNotes = [];
            const patientName = getSelectedPatientName();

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
                        body: JSON.stringify({ transcript: transcriptValue, patient_name: patientName }),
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

        const fillSoapFields = (data) => {
            console.log('DEBUG fillSoapFields received:', data);

            const soap = data.soap || {};
            const mapping = {
                'soap_subjective': soap.subjective,
                'soap_objective': soap.objective,
                'soap_assessment': soap.assessment,
                'soap_plan': soap.plan,
                'chief_complaint': data.chief_complaint || data.chiefComplaint,
                'symptoms': data.symptoms || data.symptom,
                'doctor_notes': data.doctor_notes || data.summary,
                'blood_pressure': data.vitals?.blood_pressure,
                'heart_rate': data.vitals?.heart_rate,
                'temperature': data.vitals?.temperature,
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

            if (bpField && data.vitals?.blood_pressure) {
                bpField.textContent = data.vitals.blood_pressure;
            }
            if (tempField && data.vitals?.temperature) {
                tempField.textContent = data.vitals.temperature;
            }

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

        audioUploadInput?.addEventListener('change', (event) => {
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

            setUploadStatus('Upload transcript: preview only. Use Start Recording for live speech-to-text.');
        });

        patientSearchInput?.addEventListener('input', filterPatients);

        primaryBtn?.addEventListener('click', () => {
            if (isRecording) {
                stopRecording();
                return;
            }

            startRecording();
        });

        filterPatients();
        ensureTranscriptDisplay();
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

            const soapRequest = await window.postGenerateSoap(combined);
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
            fillSoapFields(finalData);
            if (finalData.soap?.subjective) filled.push('Subjective');
            if (finalData.soap?.objective) filled.push('Objective');
            if (finalData.soap?.assessment) filled.push('Assessment');
            if (finalData.soap?.plan) filled.push('Plan');
            if (finalData.chief_complaint || finalData.chiefComplaint) filled.push('Chief Complaint');
            if (finalData.symptoms || finalData.symptom) filled.push('Symptoms');
            if (finalData.doctor_notes || finalData.summary) filled.push('Doctor Notes');
            if (finalData.vitals?.blood_pressure) filled.push('BP');
            if (finalData.vitals?.heart_rate) filled.push('HR');
            if (finalData.vitals?.temperature) filled.push('Temp');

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