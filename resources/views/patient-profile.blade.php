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
                <p class="text-slate-500 font-bold text-sm tracking-widest uppercase">ID: #PX-{{ 1000 + $patient['id'] }} • {{ $patient['gender'] }}</p>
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

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100 space-y-6">
                        <div class="flex items-center justify-between">
                            <div class="space-y-1">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">BLOOD PRESSURE</p>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-2xl font-bold text-slate-900">{{ $patient['blood_pressure'] ?? '118/76' }}</span>
                                    <span class="text-xs text-slate-500">mmHg</span>
                                </div>
                            </div>
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-100">Normal</span>
                        </div>
                        <div class="flex items-end gap-1 h-12">
                            @php $bpData = [20, 40, 35, 45, 60, 55]; @endphp
                            @foreach($bpData as $index => $height)
                                <div
                                    class="flex-1 rounded-sm transition-all duration-500 {{ $index === count($bpData) - 1 ? 'bg-indigo-600' : 'bg-indigo-200' }}"
                                    style="height: {{ $height }}%"
                                ></div>
                            @endforeach
                        </div>
                        <div class="flex justify-between text-[8px] font-bold text-slate-400 uppercase tracking-widest">
                            <span>Oct 12</span>
                            <span>Today</span>
                        </div>
                    </div>

                    <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100 space-y-6">
                        <div class="flex items-center justify-between">
                            <div class="space-y-1">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">HEART RATE</p>
                                <div class="flex items-baseline gap-1">
                                    <span class="text-2xl font-bold text-slate-900">72</span>
                                    <span class="text-xs text-slate-500">bpm</span>
                                </div>
                            </div>
                            <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-100">Stable</span>
                        </div>
                        <div class="flex items-end gap-1 h-12">
                            @php $hrData = [40, 45, 42, 48, 44, 46]; @endphp
                            @foreach($hrData as $index => $height)
                                <div
                                    class="flex-1 rounded-sm transition-all duration-500 {{ $index === count($hrData) - 1 ? 'bg-indigo-600' : 'bg-indigo-200' }}"
                                    style="height: {{ $height }}%"
                                ></div>
                            @endforeach
                        </div>
                        <div class="flex justify-between text-[8px] font-bold text-slate-400 uppercase tracking-widest">
                            <span>Oct 12</span>
                            <span>Today</span>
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
                            @foreach(array_slice($consultations, 0, 5) as $consultation)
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
@endsection