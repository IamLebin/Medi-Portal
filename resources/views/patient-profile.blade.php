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
<<<<<<< HEAD
=======

    @php
        // Helper: detect abnormal BP e.g. "142/88" → systolic > 130 or diastolic > 80
        $latestConsultation = count($consultations) > 0 ? $consultations[0] : null;

        $bpAbnormal = false;
        $hrAbnormal = false;
        $tempAbnormal = false;

        if ($latestConsultation) {
            // Blood pressure check
            $bpRaw = $latestConsultation['blood_pressure'] ?? '';
            if ($bpRaw && str_contains($bpRaw, '/')) {
                [$sys, $dia] = explode('/', $bpRaw);
                $bpAbnormal = ((int)$sys > 130) || ((int)$dia > 80);
            }

            // Heart rate check (normal: 60–100 bpm)
            $hr = (int)($latestConsultation['heart_rate'] ?? 72);
            $hrAbnormal = $hr < 60 || $hr > 100;

            // Temperature check (normal: 36.1–37.2 °C)
            $temp = (float)($latestConsultation['temperature'] ?? 36.7);
            $tempAbnormal = $temp < 36.1 || $temp > 37.5;
        }
    @endphp

    <!-- Patient Header Card -->
>>>>>>> origin/master
    <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm flex flex-col lg:flex-row gap-10 items-start lg:items-center">
        <div class="relative group">
            <div class="w-40 h-40 rounded-[2.5rem] bg-indigo-100 overflow-hidden border-4 border-white shadow-2xl transition-transform group-hover:scale-[1.02]">
                <img
                    src="https://api.dicebear.com/7.x/avataaars/svg?seed={{ urlencode($patient->name) }}"
                    alt="{{ $patient->name }}"
                    class="w-full h-full object-cover"
                />
            </div>
            <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-emerald-500 border-4 border-white rounded-2xl shadow-lg flex items-center justify-center">
                <div class="w-2 h-2 bg-white rounded-full animate-pulse"></div>
            </div>
        </div>

        <div class="flex-1 space-y-6">
            <div class="space-y-2">
<<<<<<< HEAD
                <div class="flex items-center gap-3">
                    <h2 class="text-4xl font-bold text-slate-900 tracking-tight">{{ $patient->name }}</h2>
                    <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[10px] font-bold uppercase tracking-widest border border-indigo-100">Patient</span>
                </div>
                <p class="text-slate-500 font-bold text-sm tracking-widest uppercase">ID: {{ $patient->patient_id }} • {{ $patient->gender }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <span class="px-4 py-1.5 bg-emerald-50 text-emerald-700 rounded-xl text-xs font-bold border border-emerald-100">Stable Condition</span>
                <span class="px-4 py-1.5 bg-indigo-50 text-indigo-700 rounded-xl text-xs font-bold border border-indigo-100">
                    {{ \Carbon\Carbon::parse($patient->dob)->age }} Years Old
                </span>
                <span class="px-4 py-1.5 bg-slate-50 text-slate-600 rounded-xl text-xs font-bold border border-slate-100">
                    IC: {{ $patient->ic_number }}
                </span>
=======
                {{-- Removed "Patient" label and "Stable Condition" badge --}}
                <h2 class="text-4xl font-bold text-slate-900 tracking-tight">{{ $patient['name'] }}</h2>
                <p class="text-slate-500 font-bold text-sm tracking-widest uppercase">ID: #PX-{{ 1000 + $patient['id'] }} • {{ $patient['gender'] }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <span class="px-4 py-1.5 bg-indigo-50 text-indigo-700 rounded-xl text-xs font-bold border border-indigo-100">{{ $patient['age'] }} Years Old</span>
                <span class="px-4 py-1.5 bg-slate-50 text-slate-600 rounded-xl text-xs font-bold border border-slate-100">Last Visit: {{ \Carbon\Carbon::parse($patient['last_visit'])->diffForHumans() }}</span>
>>>>>>> origin/master
            </div>
            <div class="flex flex-col gap-2 pt-2">
                <div class="flex items-center gap-2 text-sm text-slate-600">
                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                    </svg>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest w-16">IC</span>
                    <span class="font-bold text-slate-900 text-sm">{{ $patient['ic'] ?? '—' }}</span>
                </div>
                <div class="flex items-center gap-2 text-sm text-slate-600">
                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest w-16">Phone</span>
                    <span class="font-bold text-slate-900 text-sm">{{ $patient['phone'] ?? '—' }}</span>
                </div>
            </div>
        </div>

        {{-- Info Grid: BLOOD TYPE, HEIGHT, WEIGHT, BMI --}}
        <div class="grid grid-cols-2 gap-x-12 gap-y-8 flex-1 lg:border-l lg:border-slate-100 lg:pl-10">
            <div class="space-y-1">
<<<<<<< HEAD
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">CONTACT</p>
                <p class="text-sm font-bold text-slate-900">{{ $patient->phonenumber }}</p>
            </div>
            <div class="space-y-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">DOB</p>
                <p class="text-sm font-bold text-slate-900">{{ $patient->dob }}</p>
=======
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Blood Type</p>
                <p class="text-sm font-bold text-slate-900">{{ $patient['blood_type'] ?? '—' }}</p>
            </div>
            <div class="space-y-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Height</p>
                <p class="text-sm font-bold text-slate-900">{{ $patient['height'] ?? '—' }}</p>
            </div>
            <div class="space-y-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Weight</p>
                <p class="text-sm font-bold text-slate-900">{{ $patient['weight'] ?? '—' }}</p>
            </div>
            <div class="space-y-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">BMI</p>
                <p class="text-sm font-bold text-slate-900">{{ $patient['bmi'] ?? '—' }}</p>
>>>>>>> origin/master
            </div>

            <div class="col-span-full space-y-3">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Known Allergies</p>
                <div class="flex flex-wrap gap-2">
                    @if($patient->allergies && strtolower($patient->allergies) !== 'none')
                        <span class="px-4 py-1.5 bg-rose-50 text-rose-600 rounded-xl text-xs font-bold flex items-center gap-2 border border-rose-100 shadow-sm shadow-rose-50">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            {{ $patient->allergies }}
                        </span>
                    @else
                        <span class="text-slate-400 text-xs italic font-medium">No allergies recorded</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Main Grid: Timeline (big) | Vitals (small) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<<<<<<< HEAD
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm space-y-10">
                <div class="flex items-center justify-between">
                    <div class="space-y-1">
                        <h3 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-3">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Consultation Notes (SOAP)
                        </h3>
                        <p class="text-slate-500 text-sm font-medium">Recent AI-generated clinical assessments</p>
                    </div>
                </div>

                <div class="overflow-hidden rounded-3xl border border-slate-100">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                <th class="px-6 py-4">DATE</th>
                                <th class="px-6 py-4">ASSESSMENT</th>
                                <th class="px-6 py-4">PLAN</th>
                                <th class="px-6 py-4 text-right">ACTION</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-bold text-slate-700">
                            @forelse($patient->consultations as $consultation)
                                <tr class="border-b border-slate-50 last:border-none hover:bg-slate-50/50 transition-colors">
                                    <td class="px-6 py-5 font-bold text-slate-900">{{ $consultation->created_at->format('M j, Y') }}</td>
                                    <td class="px-6 py-5">{{ Str::limit($consultation->assessment, 30) }}</td>
                                    <td class="px-6 py-5">{{ Str::limit($consultation->plan, 30) }}</td>
                                    <td class="px-6 py-5 text-right">
                                        <button class="text-indigo-600 hover:text-indigo-800">View</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-slate-400 italic">No consultations found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1 bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm space-y-10">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Timeline</h3>
                    <p class="text-slate-500 text-sm font-medium">{{ $patient->consultations->count() }} total visits</p>
=======

        <!-- Consultations Timeline — now in the big 2-col box -->
        <div class="lg:col-span-2 bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm space-y-10">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <h3 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-3">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Consultation Timeline
                    </h3>
                    <p class="text-slate-500 text-sm font-medium">{{ count($consultations) }} total visits on record</p>
>>>>>>> origin/master
                </div>
            </div>

            <div class="relative space-y-10 before:absolute before:left-[9px] before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-100">
<<<<<<< HEAD
                @foreach($patient->consultations as $consultation)
=======
                @forelse($consultations as $index => $consultation)
>>>>>>> origin/master
                    <div class="relative pl-10 space-y-4 group">
                        <div class="absolute left-0 top-1.5 w-5 h-5 rounded-full border-4 border-white shadow-md bg-indigo-600"></div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                {{ $consultation->created_at->format('M j, Y') }}
                            </p>
<<<<<<< HEAD
                            <h4 class="text-lg font-bold text-indigo-900 tracking-tight">{{ $consultation->assessment ?? 'Consultation' }}</h4>
=======
                            <h4 class="text-lg font-bold text-indigo-900 tracking-tight group-hover:text-indigo-600 transition-colors">
                                {{ $consultation['chief_complaint'] ?? 'General Checkup' }}
                            </h4>
>>>>>>> origin/master
                        </div>

                        {{-- Inline vitals badges per visit --}}
                        @php
                            $vBp   = $consultation['blood_pressure'] ?? null;
                            $vHr   = isset($consultation['heart_rate']) ? (int)$consultation['heart_rate'] : null;
                            $vTemp = isset($consultation['temperature']) ? (float)$consultation['temperature'] : null;

                            $vBpBad   = false;
                            if ($vBp && str_contains($vBp, '/')) {
                                [$s, $d] = explode('/', $vBp);
                                $vBpBad = ((int)$s > 130) || ((int)$d > 80);
                            }
                            $vHrBad   = $vHr !== null && ($vHr < 60 || $vHr > 100);
                            $vTempBad = $vTemp !== null && ($vTemp < 36.1 || $vTemp > 37.5);
                        @endphp
                        <div class="flex flex-wrap gap-2">
                            @if($vBp)
                                <span class="px-3 py-1 rounded-xl text-[10px] font-bold border
                                    {{ $vBpBad ? 'bg-rose-50 text-rose-600 border-rose-200' : 'bg-slate-50 text-slate-500 border-slate-100' }}">
                                    BP {{ $vBp }} mmHg
                                    @if($vBpBad) ⚠ @endif
                                </span>
                            @endif
                            @if($vHr)
                                <span class="px-3 py-1 rounded-xl text-[10px] font-bold border
                                    {{ $vHrBad ? 'bg-rose-50 text-rose-600 border-rose-200' : 'bg-slate-50 text-slate-500 border-slate-100' }}">
                                    HR {{ $vHr }} bpm
                                    @if($vHrBad) ⚠ @endif
                                </span>
                            @endif
                            @if($vTemp)
                                <span class="px-3 py-1 rounded-xl text-[10px] font-bold border
                                    {{ $vTempBad ? 'bg-rose-50 text-rose-600 border-rose-200' : 'bg-slate-50 text-slate-500 border-slate-100' }}">
                                    Temp {{ $vTemp }}°C
                                    @if($vTempBad) ⚠ @endif
                                </span>
                            @endif
                        </div>

                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <p class="text-xs text-slate-600 leading-relaxed font-medium line-clamp-3">
<<<<<<< HEAD
                                {{ $consultation->subjective }}
=======
                                "{{ $consultation['doctor_notes'] ?? 'No notes recorded.' }}"
>>>>>>> origin/master
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-400 text-sm pl-10">No consultation history found.</p>
                @endforelse
            </div>
        </div>

        <!-- Vitals History — now in the small 1-col box -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white p-8 rounded-[3rem] border border-slate-100 shadow-sm space-y-8">
                <div class="flex items-center justify-between">
                    <div class="space-y-1">
                        <h3 class="text-xl font-bold text-slate-900 tracking-tight flex items-center gap-3">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Latest Vitals
                        </h3>
                        <p class="text-slate-400 text-xs font-medium">Most recent visit</p>
                    </div>
                    <button class="flex items-center gap-1.5 px-4 py-2 bg-indigo-50 text-indigo-600 rounded-xl font-bold text-[10px] uppercase tracking-widest hover:bg-indigo-100 transition-all border border-indigo-100">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export
                    </button>
                </div>

                {{-- Blood Pressure Card --}}
                <div class="p-5 rounded-2xl border space-y-4
                    {{ $bpAbnormal ? 'bg-rose-50 border-rose-200' : 'bg-slate-50 border-slate-100' }}">
                    <div class="flex items-center justify-between">
                        <div class="space-y-1">
                            <p class="text-[10px] font-bold uppercase tracking-widest {{ $bpAbnormal ? 'text-rose-400' : 'text-slate-400' }}">Blood Pressure</p>
                            <div class="flex items-baseline gap-1">
                                <span class="text-2xl font-bold {{ $bpAbnormal ? 'text-rose-600' : 'text-slate-900' }}">
                                    {{ $latestConsultation['blood_pressure'] ?? '—' }}
                                </span>
                                <span class="text-xs {{ $bpAbnormal ? 'text-rose-400' : 'text-slate-400' }}">mmHg</span>
                            </div>
                        </div>
                        @if($bpAbnormal)
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-rose-100 text-rose-600 border border-rose-200">
                                ⚠ High
                            </span>
                        @else
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-100">
                                Normal
                            </span>
                        @endif
                    </div>
                    <div class="flex items-end gap-1 h-10">
                        @php $bpData = [20, 40, 35, 45, 60, 55]; @endphp
                        @foreach($bpData as $i => $h)
                            <div class="flex-1 rounded-sm transition-all duration-500
                                {{ $i === count($bpData) - 1
                                    ? ($bpAbnormal ? 'bg-rose-500' : 'bg-indigo-600')
                                    : ($bpAbnormal ? 'bg-rose-200' : 'bg-indigo-200') }}"
                                style="height: {{ $h }}%">
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Heart Rate Card --}}
                <div class="p-5 rounded-2xl border space-y-4
                    {{ $hrAbnormal ? 'bg-rose-50 border-rose-200' : 'bg-slate-50 border-slate-100' }}">
                    <div class="flex items-center justify-between">
                        <div class="space-y-1">
                            <p class="text-[10px] font-bold uppercase tracking-widest {{ $hrAbnormal ? 'text-rose-400' : 'text-slate-400' }}">Heart Rate</p>
                            <div class="flex items-baseline gap-1">
                                <span class="text-2xl font-bold {{ $hrAbnormal ? 'text-rose-600' : 'text-slate-900' }}">
                                    {{ $latestConsultation['heart_rate'] ?? '—' }}
                                </span>
                                <span class="text-xs {{ $hrAbnormal ? 'text-rose-400' : 'text-slate-400' }}">bpm</span>
                            </div>
                        </div>
                        @if($hrAbnormal)
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-rose-100 text-rose-600 border border-rose-200">
                                ⚠ Abnormal
                            </span>
                        @else
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-100">
                                Stable
                            </span>
                        @endif
                    </div>
                    <div class="flex items-end gap-1 h-10">
                        @php $hrData = [40, 45, 42, 48, 44, 46]; @endphp
                        @foreach($hrData as $i => $h)
                            <div class="flex-1 rounded-sm transition-all duration-500
                                {{ $i === count($hrData) - 1
                                    ? ($hrAbnormal ? 'bg-rose-500' : 'bg-indigo-600')
                                    : ($hrAbnormal ? 'bg-rose-200' : 'bg-indigo-200') }}"
                                style="height: {{ $h }}%">
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Temperature Card --}}
                <div class="p-5 rounded-2xl border space-y-3
                    {{ $tempAbnormal ? 'bg-rose-50 border-rose-200' : 'bg-slate-50 border-slate-100' }}">
                    <div class="flex items-center justify-between">
                        <div class="space-y-1">
                            <p class="text-[10px] font-bold uppercase tracking-widest {{ $tempAbnormal ? 'text-rose-400' : 'text-slate-400' }}">Temperature</p>
                            <div class="flex items-baseline gap-1">
                                <span class="text-2xl font-bold {{ $tempAbnormal ? 'text-rose-600' : 'text-slate-900' }}">
                                    {{ $latestConsultation['temperature'] ?? '—' }}
                                </span>
                                <span class="text-xs {{ $tempAbnormal ? 'text-rose-400' : 'text-slate-400' }}">°C</span>
                            </div>
                        </div>
                        @if($tempAbnormal)
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-rose-100 text-rose-600 border border-rose-200">
                                ⚠ Fever
                            </span>
                        @else
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-100">
                                Normal
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Vitals Table --}}
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-50">
                    <h4 class="text-sm font-bold text-slate-900">Vitals Log</h4>
                    <p class="text-xs text-slate-400 mt-0.5">Last {{ count($consultations) }} visits</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50 text-[9px] font-bold text-slate-400 uppercase tracking-widest">
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3">BP</th>
                                <th class="px-4 py-3">HR</th>
                                <th class="px-4 py-3">Temp</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs font-semibold text-slate-700 divide-y divide-slate-50">
                            @foreach($consultations as $c)
                                @php
                                    $rBp = $c['blood_pressure'] ?? null;
                                    $rHr = isset($c['heart_rate']) ? (int)$c['heart_rate'] : null;
                                    $rTemp = isset($c['temperature']) ? (float)$c['temperature'] : null;

                                    $rBpBad = false;
                                    if ($rBp && str_contains($rBp, '/')) {
                                        [$rs, $rd] = explode('/', $rBp);
                                        $rBpBad = ((int)$rs > 130) || ((int)$rd > 80);
                                    }
                                    $rHrBad   = $rHr !== null && ($rHr < 60 || $rHr > 100);
                                    $rTempBad = $rTemp !== null && ($rTemp < 36.1 || $rTemp > 37.5);
                                @endphp
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-4 py-3 text-slate-500">{{ \Carbon\Carbon::parse($c['date'])->format('M j') }}</td>
                                    <td class="px-4 py-3 {{ $rBpBad ? 'text-rose-600 font-bold' : '' }}">
                                        {{ $rBp ?? '—' }}{{ $rBpBad ? ' ⚠' : '' }}
                                    </td>
                                    <td class="px-4 py-3 {{ $rHrBad ? 'text-rose-600 font-bold' : '' }}">
                                        {{ $rHr ?? '—' }}{{ $rHrBad ? ' ⚠' : '' }}
                                    </td>
                                    <td class="px-4 py-3 {{ $rTempBad ? 'text-rose-600 font-bold' : '' }}">
                                        {{ $rTemp ?? '—' }}{{ $rTempBad ? ' ⚠' : '' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    @else
        <div class="text-center p-12 bg-white rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-slate-600">Patient not found</p>
        </div>
    @endif
</div>
@endsection