@extends('layouts.app')

@section('content')
<style>
    [x-cloak] { display: none !important; }
</style>

<div class="space-y-6" x-data="patientQueue()">

    {{-- Search Bar --}}
    <div class="relative w-full max-w-md">
        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none"
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
        </svg>
        <input
            type="text"
            x-model="search"
            @input="open = search.length > 0"
            @keydown.escape="open = false; search = ''"
            @click.outside="open = false"
            placeholder="Search patients or consultations..."
            class="w-full bg-white border border-slate-200 rounded-2xl pl-11 pr-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-300 transition shadow-sm"
        >

        {{-- Dropdown Results --}}
        <div
            x-show="open && search.length > 0"
            x-cloak
            x-transition
            class="absolute top-full left-0 right-0 mt-2 bg-white border border-slate-200 rounded-2xl shadow-xl z-50 overflow-hidden"
        >
            {{-- Patients section --}}
            <template x-if="patientResults().length > 0">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-4 pt-4 pb-2">Patients</p>
                    <template x-for="p in patientResults()" :key="p.id">
                        
                            <a href="`/patients/${p.id}`"
                            class="flex items-center gap-3 px-4 py-3 hover:bg-slate-50 transition-colors"
                        >
                            <div class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold text-xs shrink-0"
                                 x-text="p.initials"></div>
                            <div>
                                <p class="text-sm font-semibold text-slate-900" x-text="p.name"></p>
                                <p class="text-xs text-slate-400" x-text="p.phone"></p>
                            </div>
                            <template x-if="p.allergies && p.allergies !== 'None'">
                                <span class="ml-auto inline-flex items-center gap-1 px-2 py-0.5 bg-rose-50 text-rose-600 border border-rose-100 rounded-full text-[10px] font-bold shrink-0">
                                    <svg class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                                    </svg>
                                    <span x-text="p.allergies"></span>
                                </span>
                            </template>
                        </a>
                    </template>
                </div>
            </template>

            {{-- Consultations section --}}
            <template x-if="consultationResults().length > 0">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest px-4 pt-4 pb-2">Consultations</p>
                    <template x-for="c in consultationResults()" :key="c.id">
                        
                            <a href="`/consultations/${c.id}`"
                            class="flex items-center gap-3 px-4 py-3 hover:bg-slate-50 transition-colors"
                        >
                            <div class="w-8 h-8 bg-slate-100 text-slate-500 rounded-xl flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-900" x-text="`#${c.id} — ${c.patient_name}`"></p>
                                <p class="text-xs text-slate-400" x-text="c.chief_complaint"></p>
                            </div>
                            <span
                                class="ml-auto px-2 py-0.5 rounded-lg text-[10px] font-bold uppercase shrink-0"
                                :class="{
                                    'bg-rose-50 text-rose-600':       c.status === 'Urgent',
                                    'bg-indigo-50 text-indigo-600':   c.status === 'Ready for Review',
                                    'bg-emerald-50 text-emerald-600': c.status === 'completed',
                                }"
                                x-text="c.status"
                            ></span>
                        </a>
                    </template>
                </div>
            </template>

            {{-- No results --}}
            <template x-if="patientResults().length === 0 && consultationResults().length === 0">
                <div class="px-4 py-6 text-center">
                    <p class="text-sm text-slate-400" x-text="`No results for &quot;${search}&quot;`"></p>
                </div>
            </template>

            <div class="h-2"></div>
        </div>
    </div>

    {{-- Hero Banner & Summary --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-gradient-to-br from-indigo-600 to-indigo-800 p-10 rounded-[2.5rem] text-white shadow-xl shadow-indigo-100 flex flex-col justify-between min-h-[280px]">
            <div class="space-y-2">
                <h2 class="text-4xl font-bold tracking-tight">Good Morning, Dr. Smith</h2>
                <p class="text-indigo-100 text-lg">
                    Clinical overview and patient updates for {{ \Carbon\Carbon::now()->format('F j, Y') }}
                </p>
            </div>
            
                <a href="{{ route('consultations.create') }}"
                class="flex items-center gap-3 bg-white text-indigo-900 px-8 py-4 rounded-2xl font-bold text-lg hover:bg-indigo-50 transition-all w-fit shadow-lg shadow-indigo-900/20"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Start New Consultation
            </a>
        </div>

        {{-- Summary card --}}
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-col gap-6">
            <div class="flex items-center justify-between">
                <h3 class="text-slate-500 font-bold text-sm tracking-wide">Today's Summary</h3>
                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-slate-50 rounded-2xl p-4">
                    <p class="text-3xl font-bold text-slate-900">{{ $stats['completed_today'] }}</p>
                    <p class="text-xs text-slate-500 mt-1 font-medium">Completed today</p>
                </div>
                <div class="bg-indigo-50 rounded-2xl p-4">
                    <p class="text-3xl font-bold text-indigo-600">{{ $stats['upcoming_today'] }}</p>
                    <p class="text-xs text-indigo-400 mt-1 font-medium">Upcoming today</p>
                </div>
                <div class="bg-emerald-50 rounded-2xl p-4">
                    <p class="text-3xl font-bold text-emerald-600">{{ $stats['avg_wait_minutes'] }}<span class="text-lg font-medium">m</span></p>
                    <p class="text-xs text-emerald-500 mt-1 font-medium">Avg. wait time</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Grid --}}
    <div class="grid lg:grid-cols-3 gap-8">

        {{-- Left Column --}}
        <div class="space-y-8">
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
                <h3 class="text-xl font-bold text-slate-900 flex items-center gap-3">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                    Quick Start Guide
                </h3>
                <div class="space-y-6">
                    @foreach([
                        ['1', 'Verify Patient ID',    'Scan QR or enter medical record number to begin'],
                        ['2', 'Sync Vitals Data',     'Connect biometric sensors for real-time tracking'],
                        ['3', 'Draft Clinical Notes', 'Review AI-assisted transcription and finalize'],
                    ] as [$n, $title, $desc])
                    <div class="flex items-start gap-4">
                        <div class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold text-sm shrink-0">
                            {{ $n }}
                        </div>
                        <div class="space-y-1">
                            <h4 class="font-bold text-slate-900 text-sm">{{ $title }}</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">{{ $desc }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            @if($criticalInsight)
            <div class="bg-indigo-50/50 p-8 rounded-[2.5rem] border border-indigo-100 space-y-4">
                <h4 class="text-[10px] font-bold text-indigo-600 uppercase tracking-widest">Critical Insight</h4>
                <p class="text-indigo-900 font-medium leading-relaxed">{{ $criticalInsight }}</p>
            </div>
            @endif
        </div>

        {{-- Right Column: Upcoming Patient Queue --}}
        <div class="lg:col-span-2 bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
            <div>
                <h3 class="text-xl font-bold text-slate-900">Upcoming Patients</h3>
                <p class="text-xs text-slate-400 mt-0.5">Next scheduled appointments for today</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                            <th class="pb-4">Patient</th>
                            <th class="pb-4">Time</th>
                            <th class="pb-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <template x-for="row in queue" :key="row.id">
    <tr class="group hover:bg-slate-50/50 transition-colors">

        {{-- Patient --}}
        <td class="py-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold text-xs shrink-0"
                     x-text="`#${row.id}`"></div>
                <span class="font-bold text-slate-900" x-text="row.patient_name"></span>
            </div>
        </td>

                                {{-- Time --}}
                                <td class="py-4">
                                    <p class="text-sm font-semibold text-slate-800" x-text="row.time"></p>
                                    <p class="text-[11px] text-slate-400" x-text="row.wait_label"></p>
                                </td>

                                {{-- Actions --}}
                                <td class="py-4 text-right">
                                    
                                        <a href="`/consultations/${row.id}`"
                                        class="px-4 py-2 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-xl text-xs font-bold transition-colors"
                                    >Start now</a>
                                </td>

                            </tr>
                        </template>

                        <tr x-show="queue.length === 0">
                            <td colspan="3" class="py-12 text-center text-slate-400 text-sm">
                                No upcoming patients scheduled
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function patientQueue() {
    const queue = @json($upcomingPatients).map(r => ({
        ...r,
        initials: r.patient_name.split(' ').map(w => w[0]?.toUpperCase() ?? '').join(''),
    }));

    const allPatients = @json($patients).map(p => ({
        ...p,
        initials: p.name.split(' ').map(w => w[0]?.toUpperCase() ?? '').join(''),
    }));

    const allConsultations = @json($consultations);

    return {
        search: '',
        open: false,
        queue,

        patientResults() {
            if (!this.search) return [];
            const q = this.search.toLowerCase();
            return allPatients.filter(p =>
                p.name.toLowerCase().includes(q) ||
                String(p.id).includes(q) ||
                (p.phone && p.phone.replace(/\D/g, '').includes(q.replace(/\D/g, '')))
            ).slice(0, 4);
        },

        consultationResults() {
            if (!this.search) return [];
            const q = this.search.toLowerCase();
            return allConsultations.filter(c =>
                String(c.id).includes(q) ||
                c.patient_name.toLowerCase().includes(q)
            ).slice(0, 4);
        },
    };
}
</script>
@endsection