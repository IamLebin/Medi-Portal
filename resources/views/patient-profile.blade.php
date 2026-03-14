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
            </div>
        </div>

        <div class="grid grid-cols-2 gap-x-12 gap-y-8 flex-1 lg:border-l lg:border-slate-100 lg:pl-10">
            <div class="space-y-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">CONTACT</p>
                <p class="text-sm font-bold text-slate-900">{{ $patient->phonenumber }}</p>
            </div>
            <div class="space-y-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">DOB</p>
                <p class="text-sm font-bold text-slate-900">{{ $patient->dob }}</p>
            </div>
            <div class="col-span-full space-y-3">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">KNOWN ALLERGIES</p>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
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
                </div>
            </div>

            <div class="relative space-y-10 before:absolute before:left-[9px] before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-100">
                @foreach($patient->consultations as $consultation)
                    <div class="relative pl-10 space-y-4 group">
                        <div class="absolute left-0 top-1.5 w-5 h-5 rounded-full border-4 border-white shadow-md bg-indigo-600"></div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                {{ $consultation->created_at->format('M j, Y') }}
                            </p>
                            <h4 class="text-lg font-bold text-indigo-900 tracking-tight">{{ $consultation->assessment ?? 'Consultation' }}</h4>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <p class="text-xs text-slate-600 leading-relaxed font-medium line-clamp-3">
                                {{ $consultation->subjective }}
                            </p>
                        </div>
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