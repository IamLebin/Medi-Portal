@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="flex items-center gap-4">
        <button
            onclick="window.history.back()"
            class="p-2 hover:bg-white rounded-xl text-slate-500 transition-all border border-transparent hover:border-slate-200 hover:shadow-sm"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>
        <div class="flex items-center gap-2 text-sm text-slate-500">
            <span>Portal</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
            <span class="font-medium text-slate-900">Patients</span>
        </div>
    </div>

    @if($patient)
    <!-- Patient Header Card -->
    <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm flex flex-col lg:flex-row gap-10 items-start lg:items-center">
        <div class="relative group">
            <div class="w-40 h-40 rounded-[2.5rem] bg-indigo-100 overflow-hidden border-4 border-white shadow-2xl transition-transform group-hover:scale-[1.02]">
                <img
                    src="https://api.dicebear.com/7.x/avataaars/svg?seed={{ $patient['name'] }}"
                    alt="{{ $patient['name'] }}"
                    class="w-full h-full object-cover"
                />
            </div>
            <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-emerald-500 border-4 border-white rounded-2xl shadow-lg flex items-center justify-center">
                <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
            </div>
        </div>

        <div class="flex-1 space-y-6">
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <h2 class="text-4xl font-bold text-slate-900 tracking-tight">{{ $patient['name'] }}</h2>
                    <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[10px] font-bold uppercase tracking-widest border border-indigo-100">Patient</span>
                </div>
                <p class="text-slate-500 font-bold text-sm tracking-widest uppercase">ID: #{{ $patient['display_id'] ?? str_pad($patient['id'], 4, '0', STR_PAD_LEFT) }} • {{ $patient['gender'] }}</p>
            </div>
            <button
                onclick="document.getElementById('edit-patient-modal').classList.remove('hidden')"
                class="flex items-center gap-2 px-5 py-2.5 bg-indigo-50 text-indigo-600 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-indigo-100 transition-all border border-indigo-100 self-start mt-1"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </button>
            <div class="flex flex-col gap-2 pt-1">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                    </svg>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest w-14">IC</span>
                    <span class="text-sm font-bold text-slate-700">{{ $patient['ic_number'] ?? '—' }}</span>
                </div>
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest w-14">PHONE</span>
                    <span class="text-sm font-bold text-slate-700">{{ $patient['phonenumber'] ?? '—' }}</span>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <span class="px-4 py-1.5 bg-emerald-50 text-emerald-700 rounded-xl text-xs font-bold border border-emerald-100">Stable Condition</span>
                <span class="px-4 py-1.5 bg-indigo-50 text-indigo-700 rounded-xl text-xs font-bold border border-indigo-100">{{ $patient['age'] }} Years Old</span>
                <span class="px-4 py-1.5 bg-slate-50 text-slate-600 rounded-xl text-xs font-bold border border-slate-100">Last Visit: {{ \Carbon\Carbon::parse($patient['last_visit'])->diffForHumans() }}</span>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-x-12 gap-y-8 flex-1 lg:border-l lg:border-slate-100 lg:pl-10">
            <div class="space-y-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">BLOOD TYPE</p>
                <p class="text-sm font-bold text-slate-900">{{ $patient['blood_type'] ?? 'A+' }}</p>
            </div>
            <div class="space-y-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">HEIGHT</p>
                <p class="text-sm font-bold text-slate-900">{{ $patient['height'] ?? '178 cm' }}</p>
            </div>
            <div class="space-y-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">WEIGHT</p>
                <p class="text-sm font-bold text-slate-900">{{ $patient['weight'] ?? '72.4 kg' }}</p>
            </div>
            <div class="space-y-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">BMI</p>
                <p class="text-sm font-bold text-slate-900">{{ $patient['bmi'] ?? '22.8 (Normal)' }}</p>
            </div>
            <div class="col-span-full space-y-3">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">KNOWN ALLERGIES</p>
                <div class="flex flex-wrap gap-2">
                    @if($patient['allergies'] && $patient['allergies'] !== 'None')
                        @foreach(explode(',', $patient['allergies']) as $allergy)
                            <span class="px-4 py-1.5 bg-rose-50 text-rose-600 rounded-xl text-xs font-bold flex items-center gap-2 border border-rose-100 shadow-sm shadow-rose-50">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                {{ trim($allergy) }}
                            </span>
                        @endforeach
                    @else
                        <span class="text-slate-400 text-xs italic font-medium">No allergies recorded</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Vitals History -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm space-y-10">
                <div class="flex items-center justify-between">
                    <div class="space-y-1">
                        <h3 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-3">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Vitals History
                        </h3>
                        <p class="text-slate-500 text-sm font-medium">Health metrics over the last 6 months</p>
                    </div>
                    <button class="flex items-center gap-2 px-6 py-2.5 bg-indigo-50 text-indigo-600 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-indigo-100 transition-all border border-indigo-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export Data
                    </button>
                </div>

                @php
                    $chartConsultations = collect($consultations)->sortByDesc('date')->take(6)->sortBy('date')->values();
                    $chartBars = [];
                    foreach ($chartConsultations as $c) {
                        $bpStr = $c['blood_pressure'] ?? null;
                        $bpParts = $bpStr ? explode('/', (string)$bpStr) : [];
                        $systolic = count($bpParts) >= 2 ? (int)$bpParts[0] : null;
                        $hr = (isset($c['heart_rate']) && $c['heart_rate'] !== null && $c['heart_rate'] !== '') ? (int)$c['heart_rate'] : null;
                        $chartBars[] = [
                            'consultation' => $c,
                            'systolic' => $systolic,
                            'hr' => $hr,
                            'dateLabel' => \Carbon\Carbon::parse($c['date'])->format('M j'),
                        ];
                    }
                    $allSystolic = array_filter(array_column($chartBars, 'systolic'));
                    $allHr       = array_filter(array_column($chartBars, 'hr'));
                    $maxSystolic = !empty($allSystolic) ? (int)max($allSystolic) : 160;
                    $maxHr       = !empty($allHr)       ? (int)max($allHr)       : 120;
                    $latestBp    = collect($chartBars)->whereNotNull('systolic')->last()['consultation']['blood_pressure'] ?? '—';
                    $latestHr    = collect($chartBars)->whereNotNull('hr')->last()['hr'] ?? '—';
                    $firstDate   = !empty($chartBars) ? $chartBars[0]['dateLabel'] : 'Past';
                    $lastDate    = !empty($chartBars) ? $chartBars[count($chartBars) - 1]['dateLabel'] : 'Today';
                    $vitalBarDataJson = json_encode(
                        array_map(fn($b) => $b['consultation'], $chartBars),
                        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
                    );
                @endphp
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Blood Pressure Chart -->
                    <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100 space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="space-y-1">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">BLOOD PRESSURE</p>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-2xl font-bold text-slate-900">{{ $latestBp }}</span>
                                    <span class="text-xs text-slate-500">mmHg</span>
                                </div>
                            </div>
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-100">Normal</span>
                        </div>
                        @if(!empty($chartBars))
                            <p class="text-[9px] text-slate-400 font-medium">Click a bar to view that visit's reading</p>
                        @endif
                        <div class="flex items-end gap-1.5 h-16">
                            @if(empty($chartBars))
                                @foreach([20,40,35,45,60,55] as $i => $h)
                                    <div class="flex-1 rounded-sm {{ $i === 5 ? 'bg-indigo-600' : 'bg-indigo-200' }}" style="height:{{ $h }}%"></div>
                                @endforeach
                            @else
                                @foreach($chartBars as $barIndex => $bar)
                                    @php
                                        $bh = $bar['systolic'] ? max(8, (int)round($bar['systolic'] / $maxSystolic * 100)) : 8;
                                        $bIsLast = $barIndex === count($chartBars) - 1;
                                    @endphp
                                    <div
                                        class="flex-1 rounded-sm transition-all duration-300 cursor-pointer hover:brightness-125 hover:scale-y-110 origin-bottom {{ $bIsLast ? 'bg-indigo-600' : 'bg-indigo-200' }}"
                                        style="height: {{ $bh }}%"
                                        onclick="showVitalHistory({{ $barIndex }})"
                                        title="{{ $bar['consultation']['blood_pressure'] ?? '—' }} mmHg — {{ $bar['dateLabel'] }}"
                                    ></div>
                                @endforeach
                            @endif
                        </div>
                        <div class="flex justify-between text-[8px] font-bold text-slate-400 uppercase tracking-widest">
                            <span>{{ $firstDate }}</span>
                            <span>{{ $lastDate }}</span>
                        </div>
                    </div>

                    <!-- Heart Rate Chart -->
                    <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100 space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="space-y-1">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">HEART RATE</p>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-2xl font-bold text-slate-900">{{ $latestHr }}</span>
                                    <span class="text-xs text-slate-500">bpm</span>
                                </div>
                            </div>
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-100">Stable</span>
                        </div>
                        @if(!empty($chartBars))
                            <p class="text-[9px] text-slate-400 font-medium">Click a bar to view that visit's reading</p>
                        @endif
                        <div class="flex items-end gap-1.5 h-16">
                            @if(empty($chartBars))
                                @foreach([40,45,42,48,44,46] as $i => $h)
                                    <div class="flex-1 rounded-sm {{ $i === 5 ? 'bg-indigo-600' : 'bg-indigo-200' }}" style="height:{{ $h }}%"></div>
                                @endforeach
                            @else
                                @foreach($chartBars as $barIndex => $bar)
                                    @php
                                        $hh = $bar['hr'] ? max(8, (int)round($bar['hr'] / $maxHr * 100)) : 8;
                                        $hIsLast = $barIndex === count($chartBars) - 1;
                                    @endphp
                                    <div
                                        class="flex-1 rounded-sm transition-all duration-300 cursor-pointer hover:brightness-125 hover:scale-y-110 origin-bottom {{ $hIsLast ? 'bg-indigo-600' : 'bg-indigo-200' }}"
                                        style="height: {{ $hh }}%"
                                        onclick="showVitalHistory({{ $barIndex }})"
                                        title="{{ $bar['hr'] ?? '—' }} bpm — {{ $bar['dateLabel'] }}"
                                    ></div>
                                @endforeach
                            @endif
                        </div>
                        <div class="flex justify-between text-[8px] font-bold text-slate-400 uppercase tracking-widest">
                            <span>{{ $firstDate }}</span>
                            <span>{{ $lastDate }}</span>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-3xl border border-slate-100">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                <th class="px-6 py-4">DATE</th>
                                <th class="px-6 py-4">BP (MMHG)</th>
                                <th class="px-6 py-4">WEIGHT (KG)</th>
                                <th class="px-6 py-4">PULSE (BPM)</th>
                                <th class="px-6 py-4">TEMP (°C)</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-bold text-slate-700">
                            @foreach(collect($consultations)->take(5) as $consultation)
                                <tr class="border-b border-slate-50 last:border-none hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-5 font-bold text-slate-900">{{ \Carbon\Carbon::parse($consultation['date'])->format('M j, Y') }}</td>
                                    <td class="px-6 py-5">{{ $consultation['blood_pressure'] ?? '118/76' }}</td>
                                    <td class="px-6 py-5">{{ $patient['weight'] ?? '68.4' }}</td>
                                    <td class="px-6 py-5">{{ $consultation['heart_rate'] ?? '72' }}</td>
                                    <td class="px-6 py-5">{{ $consultation['temperature'] ?? '36.7' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Consultations Timeline -->
        <div class="lg:col-span-1 bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm space-y-10">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <h3 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-3">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Timeline
                    </h3>
                    <p class="text-slate-500 text-sm font-medium">{{ count($consultations) }} total visits</p>
                </div>
                <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[10px] font-bold uppercase tracking-widest">History</span>
            </div>

            <div class="relative space-y-10 before:absolute before:left-[9px] before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-100">
                @foreach($consultations as $index => $consultation)
                    <div class="relative pl-10 space-y-4 group">
                        <div class="absolute left-0 top-1.5 w-5 h-5 rounded-full border-4 border-white shadow-md transition-transform group-hover:scale-110 {{ $index === 0 ? 'bg-indigo-600' : 'bg-slate-300' }}"></div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                {{ \Carbon\Carbon::parse($consultation['date'])->format('M j, Y') }} • {{ $consultation['type'] ?? 'FOLLOW-UP' }}
                            </p>
                            <h4 class="text-lg font-bold text-indigo-900 tracking-tight group-hover:text-indigo-600 transition-colors">{{ $consultation['chief_complaint'] ?? 'General Checkup' }}</h4>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <p class="text-xs text-slate-600 leading-relaxed font-medium line-clamp-3">
                                "{{ $consultation['doctor_notes'] ?? 'Patient reports slight dizziness in mornings. Continuing current dosage and monitoring blood pressure daily.' }}"
                            </p>
                        </div>
                        <button class="flex items-center gap-2 px-6 py-2 bg-white text-indigo-600 rounded-xl font-bold text-[10px] uppercase tracking-widest hover:bg-indigo-50 transition-all border border-slate-100 shadow-sm">
                            View Full SOAP
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @else
        <div class="text-center p-12 bg-white rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-slate-600">Patient not found</p>
        </div>
    @endif
</div>

<!-- Edit Patient Modal -->
<div id="edit-patient-modal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center z-50 p-4" onclick="if(event.target===this)document.getElementById('edit-patient-modal').classList.add('hidden')">
    <div class="bg-white p-8 rounded-[2rem] max-w-lg w-full shadow-2xl space-y-6 max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between">
            <h3 class="text-xl font-bold text-slate-900">Edit Patient</h3>
            <button onclick="document.getElementById('edit-patient-modal').classList.add('hidden')" class="p-2 hover:bg-slate-100 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('patients.update', $patient['id']) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-700">Full Name</label>
                <input type="text" name="name" value="{{ $patient['name'] }}"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none" required />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">IC Number</label>
                    <input type="text" name="ic_number" value="{{ $patient['ic_number'] ?? '' }}"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="e.g. 901234-56-7890" />
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Phone Number</label>
                    <input type="tel" name="contact" value="{{ $patient['phonenumber'] ?? '' }}"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="e.g. +60 12-345 6789" />
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Date of Birth</label>
                    <input type="date" name="dob"
                        value="{{ $patient['dob'] ?? '' }}"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none" />
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Gender</label>
                    <select name="gender" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option {{ ($patient['gender'] ?? '') === 'Male'   ? 'selected' : '' }}>Male</option>
                        <option {{ ($patient['gender'] ?? '') === 'Female' ? 'selected' : '' }}>Female</option>
                        <option {{ !in_array($patient['gender'] ?? '', ['Male','Female']) ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Blood Type</label>
                    <input type="text" name="blood_type" value="{{ $patient['blood_type'] ?? '' }}"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="A+" />
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Height</label>
                    <input type="text" name="height" value="{{ $patient['height'] ?? '' }}"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="170 cm" />
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Weight</label>
                    <input type="text" name="weight" value="{{ $patient['weight'] ?? '' }}"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="65 kg" />
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-sm font-bold text-slate-700">Allergies</label>
                <input type="text" name="allergies" value="{{ $patient['allergies'] !== 'None' ? $patient['allergies'] : '' }}"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                    placeholder="Separate multiple with commas" />
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="document.getElementById('edit-patient-modal').classList.add('hidden')"
                    class="px-6 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-200 transition-all">
                    Cancel
                </button>
                <button type="submit"
                    class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 transition-all">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Vitals History Detail Modal -->
<div id="vital-history-modal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center z-50 p-4" onclick="if(event.target===this)document.getElementById('vital-history-modal').classList.add('hidden')">
    <div class="bg-white rounded-[2rem] p-8 max-w-sm w-full shadow-2xl space-y-6" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between">
            <h3 class="text-xl font-bold text-slate-900">Vitals Reading</h3>
            <button onclick="document.getElementById('vital-history-modal').classList.add('hidden')" class="p-2 hover:bg-slate-100 rounded-xl transition-colors">
                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <p id="vhm-date" class="text-xs font-bold text-slate-400 uppercase tracking-widest"></p>
        <div class="grid grid-cols-3 gap-3">
            <div class="bg-slate-50 rounded-2xl p-4 space-y-1 border border-slate-100 text-center">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">BP</p>
                <p id="vhm-bp" class="text-base font-bold text-slate-900"></p>
                <p class="text-[9px] text-slate-400">mmHg</p>
            </div>
            <div class="bg-slate-50 rounded-2xl p-4 space-y-1 border border-slate-100 text-center">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Heart Rate</p>
                <p id="vhm-hr" class="text-base font-bold text-slate-900"></p>
                <p class="text-[9px] text-slate-400">bpm</p>
            </div>
            <div class="bg-slate-50 rounded-2xl p-4 space-y-1 border border-slate-100 text-center">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Temp</p>
                <p id="vhm-temp" class="text-base font-bold text-slate-900"></p>
                <p class="text-[9px] text-slate-400">°C</p>
            </div>
        </div>
        <div class="bg-indigo-50 rounded-2xl p-4 border border-indigo-100">
            <p class="text-[9px] font-bold text-indigo-400 uppercase tracking-widest mb-2">Chief Complaint</p>
            <p id="vhm-complaint" class="text-sm font-medium text-indigo-900"></p>
        </div>
    </div>
</div>

@if(!empty($chartBars))
<script>
const vitalBarData = {!! $vitalBarDataJson !!};
function showVitalHistory(index) {
    const data = vitalBarData[index];
    if (!data) return;
    const rawDate = data.date ?? '';
    let dateLabel = rawDate;
    try {
        const d = new Date(rawDate + 'T00:00:00');
        if (!isNaN(d)) dateLabel = d.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
    } catch(e) {}
    document.getElementById('vhm-date').textContent = dateLabel;
    document.getElementById('vhm-bp').textContent   = data.blood_pressure ?? '—';
    document.getElementById('vhm-hr').textContent   = data.heart_rate     ?? '—';
    document.getElementById('vhm-temp').textContent = data.temperature    ?? '—';
    document.getElementById('vhm-complaint').textContent = data.chief_complaint || 'Not recorded';
    document.getElementById('vital-history-modal').classList.remove('hidden');
}
</script>
@endif

@endsection