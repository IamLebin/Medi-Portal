@extends('layouts.app')
@section('content')
@section('content')

{{-- Pass PHP data to JS safely --}}
<script>
    window.upcomingPatients = @json($upcomingPatients);
</script>

<div class="space-y-8" x-data="{
    search: '',
    showFilters: false,
    filterDate: '',
    filterStatus: '',
    upcomingPatients: window.upcomingPatients,

    matchesSearch(name, id, date) {
        if (!this.search) return true;
        const q = this.search.toLowerCase();
        return name.toLowerCase().includes(q) ||
               String(id).includes(q) ||
               date.toLowerCase().includes(q);
    },

    matchesDate(date) {
        if (!this.filterDate) return true;
        return date === this.filterDate;
    },

    matchesStatus(status) {
        if (!this.filterStatus) return true;
        return status.toLowerCase() === this.filterStatus.toLowerCase();
    },

    matchesUpcoming(name, id) {
        const todayStr = '{{ now()->format('M j, Y') }}';
        const rawDate  = '{{ now()->toDateString() }}';
        const nameOk   = this.matchesSearch(name, id, todayStr);
        const dateOk   = this.matchesDate(rawDate);
        const statusOk = this.matchesStatus('Scheduled');
        return nameOk && dateOk && statusOk;
    },

    get hasAnyUpcomingMatch() {
        return this.upcomingPatients.some(u => this.matchesUpcoming(u.patient_name, u.id));
    },

    clearFilters() {
        this.search     = '';
        this.filterDate = '';
        this.filterStatus = '';
    },

    get activeFilterCount() {
        return [this.filterDate, this.filterStatus].filter(v => v !== '').length;
    }
}">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1">
            <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Consultations</h2>
            <p class="text-slate-500 font-medium">Manage upcoming appointments and review past sessions</p>
        </div>
        
            <a href="{{ route('consultations.create') }}"
            class="bg-indigo-600 text-white px-8 py-3.5 rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 flex items-center gap-2 w-fit"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            New Consultation
        </a>
    </div>

    {{-- Search & Filters --}}
    <div class="space-y-3">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="relative flex-1">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    type="text"
                    x-model="search"
                    placeholder="Search by patient name or consultation ID..."
                    class="w-full pl-12 pr-4 py-4 bg-white border border-slate-200 rounded-[1.5rem] text-sm focus:ring-2 focus:ring-indigo-500 outline-none shadow-sm"
                />
            </div>
            <button
                @click="showFilters = !showFilters"
                :class="showFilters ? 'border-indigo-300 text-indigo-600 bg-indigo-50' : ''"
                class="relative flex items-center gap-2 px-6 py-4 bg-white border border-slate-200 rounded-[1.5rem] text-slate-600 font-bold text-sm hover:bg-slate-50 transition-all shadow-sm"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                </svg>
                Filters
                <span
                    x-show="activeFilterCount > 0"
                    x-cloak
                    x-text="activeFilterCount"
                    class="absolute -top-2 -right-2 w-5 h-5 bg-indigo-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center"
                ></span>
            </button>
            <button
                x-show="search !== '' || filterDate !== '' || filterStatus !== ''"
                x-cloak
                @click="clearFilters()"
                class="flex items-center gap-2 px-6 py-4 bg-rose-50 border border-rose-100 rounded-[1.5rem] text-rose-500 font-bold text-sm hover:bg-rose-100 transition-all"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Clear
            </button>
        </div>

        {{-- Filter panel --}}
        <div
            x-show="showFilters"
            x-cloak
            x-transition
            class="bg-white border border-slate-200 rounded-[1.5rem] p-6 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-6"
        >
            <div class="space-y-2">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Date</label>
                <div class="relative">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <input
                        type="date"
                        x-model="filterDate"
                        class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-300 outline-none"
                    />
                </div>
                <p class="text-[10px] text-slate-400">Show consultations on a specific date</p>
            </div>
            <div class="space-y-2">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Status</label>
                <div class="flex flex-wrap gap-2 pt-1">
                    <button @click="filterStatus = ''" :class="filterStatus === '' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-500 hover:bg-slate-200'" class="px-4 py-2 rounded-xl text-xs font-bold transition-all">All</button>
                    <button @click="filterStatus = 'completed'" :class="filterStatus === 'completed' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500 hover:bg-slate-200'" class="px-4 py-2 rounded-xl text-xs font-bold transition-all">Completed</button>
                    <button @click="filterStatus = 'Ready for Review'" :class="filterStatus === 'Ready for Review' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-500 hover:bg-slate-200'" class="px-4 py-2 rounded-xl text-xs font-bold transition-all">Ready for Review</button>
                    <button @click="filterStatus = 'Urgent'" :class="filterStatus === 'Urgent' ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-500 hover:bg-slate-200'" class="px-4 py-2 rounded-xl text-xs font-bold transition-all">Urgent</button>
                    <button @click="filterStatus = 'Scheduled'" :class="filterStatus === 'Scheduled' ? 'bg-slate-600 text-white' : 'bg-slate-100 text-slate-500 hover:bg-slate-200'" class="px-4 py-2 rounded-xl text-xs font-bold transition-all">Scheduled</button>
                </div>
            </div>
            <div class="space-y-2">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Quick select</label>
                <div class="flex flex-wrap gap-2 pt-1">
                    <button @click="filterDate = '{{ now()->toDateString() }}'" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-500 hover:bg-indigo-50 hover:text-indigo-600 transition-all">Today</button>
                    <button @click="filterDate = '{{ now()->subDay()->toDateString() }}'" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-500 hover:bg-indigo-50 hover:text-indigo-600 transition-all">Yesterday</button>
                    <button @click="filterDate = '{{ now()->startOfWeek()->toDateString() }}'" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-500 hover:bg-indigo-50 hover:text-indigo-600 transition-all">This week</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Upcoming Consultations — hidden when no cards match --}}
    <div class="space-y-4" x-show="hasAnyUpcomingMatch" x-cloak>
        <div>
            <h3 class="text-lg font-bold text-slate-900">Upcoming Today</h3>
            <p class="text-xs text-slate-400 mt-0.5">Next scheduled appointments — click Start now when the patient arrives</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($upcomingPatients as $upcoming)
            <div
                class="@if($loop->first) bg-indigo-600 border border-indigo-700 @else bg-white border border-slate-100 @endif rounded-[2rem] p-6 shadow-sm flex flex-col gap-4 hover:shadow-md transition-shadow"
                x-show="matchesUpcoming('{{ $upcoming['patient_name'] }}', '{{ $upcoming['id'] }}')"
                x-cloak
            >
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 @if($loop->first) bg-white/20 text-white @else bg-indigo-50 text-indigo-600 @endif rounded-xl text-xs font-bold">
                        #{{ $upcoming['id'] }}
                    </span>
                    <span class="text-xs @if($loop->first) text-indigo-200 @else text-slate-400 @endif font-medium">
                        {{ $upcoming['time'] }}
                    </span>
                </div>
                <div>
                    <p class="text-base font-bold @if($loop->first) text-white @else text-slate-900 @endif">
                        {{ $upcoming['patient_name'] }}
                    </p>
                    <p class="text-xs @if($loop->first) text-indigo-200 @else text-slate-400 @endif mt-0.5">
                        {{ $upcoming['wait_label'] }}
                    </p>
                </div>
                @if($loop->first)
                <span class="text-[10px] font-bold uppercase tracking-widest text-indigo-200">▶ Next up</span>
                @endif
                
                    <a href="/consultations/{{ $upcoming['id'] }}"
                    class="mt-auto w-full text-center px-4 py-2.5 @if($loop->first) bg-white text-indigo-600 hover:bg-indigo-50 @else bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white @endif rounded-xl text-sm font-bold transition-all"
                >
                    Start now
                </a>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Divider --}}
    <div class="border-t border-slate-100"></div>

    {{-- Consultation History --}}
    <div class="space-y-4">
        <div>
            <h3 class="text-lg font-bold text-slate-900">Consultation History</h3>
            <p class="text-xs text-slate-400 mt-0.5">Review past clinical sessions and AI-generated notes</p>
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
            @if($consultations->isEmpty())
                <div class="p-24 text-center space-y-4">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto">
                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <p class="text-slate-900 font-bold text-lg">No records found</p>
                    <p class="text-slate-500">Start a new consultation to begin tracking</p>
                </div>
            @else
                <div class="divide-y divide-slate-50">
                    @foreach($consultations as $consultation)
                        
                            <a href="{{ route('consultations.show', $consultation['id']) }}"
                            class="w-full flex items-center justify-between p-8 hover:bg-slate-50/50 transition-colors group"
                            x-show="
                                matchesSearch(
                                    '{{ strtolower($consultation['patient_name']) }}',
                                    '{{ $consultation['id'] }}',
                                    '{{ \Carbon\Carbon::parse($consultation['date'])->format('M j, Y') }}'
                                ) &&
                                matchesDate('{{ $consultation['date'] }}') &&
                                matchesStatus('{{ $consultation['status'] }}')
                            "
                        >
                            <div class="flex items-center gap-8">
                                <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 font-bold text-sm group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                    #{{ $consultation['id'] }}
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">
                                        {{ $consultation['patient_name'] }}
                                    </h3>
                                    <div class="flex items-center gap-6 text-sm text-slate-500 mt-2 font-medium">
                                        <span class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            {{ \Carbon\Carbon::parse($consultation['date'])->format('M j, Y') }}
                                        </span>
                                        <span class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            {{ $consultation['time'] }}
                                        </span>
                                        <span class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            {{ $consultation['duration'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-6">
                                <span class="px-4 py-1.5 rounded-xl text-[10px] font-bold uppercase tracking-widest
                                    @if($consultation['status'] === 'completed') bg-emerald-50 text-emerald-600
                                    @elseif($consultation['status'] === 'Urgent') bg-rose-50 text-rose-600
                                    @else bg-indigo-50 text-indigo-600
                                    @endif">
                                    {{ ucfirst($consultation['status']) }}
                                </span>
                                <svg class="w-5 h-5 text-slate-300 group-hover:text-indigo-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</div>
@endsection