@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Hero Banner & Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-gradient-to-br from-indigo-600 to-indigo-800 p-10 rounded-[2.5rem] text-white shadow-xl shadow-indigo-100 flex flex-col justify-between min-h-[320px]">
            <div class="space-y-2">
                <h2 class="text-4xl font-bold tracking-tight">Good Morning, Dr. Smith</h2>
                <p class="text-indigo-100 text-lg">Clinical overview and patient updates for {{ \Carbon\Carbon::now()->format('F j, Y') }}</p>
            </div>
            <a
                href="{{ route('consultations.create') }}"
                class="flex items-center gap-3 bg-white text-indigo-900 px-8 py-4 rounded-2xl font-bold text-lg hover:bg-indigo-50 transition-all w-fit shadow-lg shadow-indigo-900/20"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Start New Consultation
            </a>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <h3 class="text-slate-500 font-bold text-sm tracking-wide">Today's Summary</h3>
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
            </div>
            <div class="space-y-1">
                <p class="text-6xl font-bold text-slate-900">{{ count($consultations) }}</p>
                <p class="text-slate-500 font-medium">Consultations completed</p>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between text-xs font-bold">
                    <span class="text-slate-400 uppercase tracking-widest">Daily Goal: 15</span>
                    <span class="text-emerald-600">{{ round((count($consultations) / 15) * 100) }}%</span>
                </div>
                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-emerald-500 rounded-full" style="width: {{ round((count($consultations) / 15) * 100) }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Left Column: Quick Start & Insights -->
        <div class="space-y-8">
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
                <h3 class="text-xl font-bold text-slate-900 flex items-center gap-3">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                    </svg>
                    Quick Start Guide
                </h3>
                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold text-sm shrink-0">
                            1
                        </div>
                        <div class="space-y-1">
                            <h4 class="font-bold text-slate-900 text-sm">Verify Patient ID</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Scan QR or enter medical record number to begin</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold text-sm shrink-0">
                            2
                        </div>
                        <div class="space-y-1">
                            <h4 class="font-bold text-slate-900 text-sm">Sync Vitals Data</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Connect biometric sensors for real-time tracking</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold text-sm shrink-0">
                            3
                        </div>
                        <div class="space-y-1">
                            <h4 class="font-bold text-slate-900 text-sm">Draft Clinical Notes</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">Review AI-assisted transcription and finalize</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-indigo-50/50 p-8 rounded-[2.5rem] border border-indigo-100 space-y-4">
                <h4 class="text-[10px] font-bold text-indigo-600 uppercase tracking-widest">Critical Insight</h4>
                <p class="text-indigo-900 font-medium leading-relaxed">
                    Shift handover reported 3 patients in the Oncology wing showing elevated temperatures. Reviewing...
                </p>
            </div>
        </div>

        <!-- Right Column: Patient Queue -->
        <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-slate-900">Patient Queue</h3>
                <div class="flex bg-slate-100 p-1 rounded-xl">
                    <button class="px-4 py-1.5 bg-white text-slate-900 rounded-lg text-xs font-bold shadow-sm">All Status</button>
                    <button class="px-4 py-1.5 text-slate-500 rounded-lg text-xs font-bold hover:text-slate-700 transition-colors">Urgent Only</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                            <th class="pb-4">PATIENT NAME</th>
                            <th class="pb-4">LAST VISIT</th>
                            <th class="pb-4">STATUS</th>
                            <th class="pb-4 text-right">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($consultations as $consultation)
                            <tr class="group hover:bg-slate-50/50 transition-colors">
                                <td class="py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-600 font-bold text-sm">
                                            @php $initials = collect(explode(' ', $consultation['patient_name']))->map(fn($name) => strtoupper(substr($name, 0, 1)))->join(''); @endphp
                                            {{ $initials }}
                                        </div>
                                        <span class="font-bold text-slate-900">{{ $consultation['patient_name'] }}</span>
                                    </div>
                                </td>
                                <td class="py-4 text-sm text-slate-500 font-medium">{{ \Carbon\Carbon::parse($consultation['date'])->format('M j, Y') }}</td>
                                <td class="py-4">
                                    <span class="px-3 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider
                                        @if($consultation['status'] === 'Urgent') bg-rose-50 text-rose-600
                                        @elseif($consultation['status'] === 'Ready for Review') bg-indigo-50 text-indigo-600
                                        @else bg-emerald-50 text-emerald-600
                                        @endif">
                                        {{ $consultation['status'] ?? 'Stable' }}
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    <a
                                        href="{{ route('consultations.show', $consultation['id']) }}"
                                        class="text-indigo-600 font-bold text-xs hover:underline"
                                    >
                                        Review Record
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center text-slate-500">No patients in queue</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection