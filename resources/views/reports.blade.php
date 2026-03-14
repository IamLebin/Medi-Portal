@extends('layouts.app')

@section('content')
<div class="space-y-8">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="space-y-1">
            <h2 class="text-3xl font-bold text-indigo-800 tracking-tight">Reports & Analytics</h2>
            <p class="text-indigo-400 font-medium">Clinical performance metrics and AI-generated insights</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('reports.export') }}" class="flex items-center gap-2 px-8 py-2.5 bg-indigo-800 text-white rounded-xl font-bold text-sm hover:bg-indigo-900 transition-all shadow-xl shadow-indigo-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export All PDFs
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <div class="bg-indigo-50 p-8 rounded-[2rem] border border-indigo-100 shadow-sm space-y-6 hover:shadow-md transition-all group">
            <span class="text-[10px] font-bold text-indigo-400 tracking-widest uppercase">CONSULTATIONS TODAY</span>
            <p class="text-4xl font-bold text-indigo-800 tracking-tight">{{ $consultationsToday }}</p>
        </div>

        <div class="bg-indigo-50 p-8 rounded-[2rem] border border-indigo-100 shadow-sm space-y-6 hover:shadow-md transition-all group">
            <span class="text-[10px] font-bold text-indigo-400 tracking-widest uppercase">TOTAL CONSULTATIONS</span>
            <p class="text-4xl font-bold text-indigo-800 tracking-tight">{{ $totalConsultations }}</p>
        </div>

        <div class="bg-indigo-50 p-8 rounded-[2rem] border border-indigo-100 shadow-sm space-y-6 hover:shadow-md transition-all group">
            <span class="text-[10px] font-bold text-indigo-400 tracking-widest uppercase">COMPLETION RATE</span>
            <p class="text-4xl font-bold text-indigo-800 tracking-tight">{{ $completionRate }}%</p>
        </div>
    </div>

    <!-- Consultation Categories + Patient Log -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-indigo-50 p-10 rounded-[2.5rem] border border-indigo-100 shadow-sm space-y-8">
            <h3 class="text-2xl font-bold text-indigo-800 tracking-tight">Consultation Categories</h3>
            <div class="space-y-4">
                @foreach($categories as $category => $count)
                    <div class="flex items-center justify-between p-4 bg-indigo-100 rounded-2xl">
                        <span class="font-bold text-indigo-800 text-sm">{{ $category }}</span>
                        <span class="px-4 py-1 bg-indigo-50 border border-indigo-200 rounded-lg font-bold text-indigo-800 text-sm">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-indigo-800 p-10 rounded-[2.5rem] shadow-xl flex flex-col justify-center items-center text-center space-y-6">
            <div class="p-4 bg-indigo-700 rounded-full text-indigo-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <div class="space-y-2">
                <h4 class="text-indigo-50 font-bold text-xl">Full Audit Log</h4>
                <p class="text-indigo-200 text-sm">Download the comprehensive history of all clinical encounters.</p>
            </div>
            <a href="{{ route('report-patient-log') }}" 
               class="w-full py-4 px-8 bg-indigo-50 text-indigo-800 font-bold rounded-2xl hover:bg-indigo-100 transition-all shadow-lg">
                View Patient Log
            </a>
        </div>
    </div>

    <!-- Quick Access Patients -->
    <div class="bg-indigo-50 p-10 rounded-[2.5rem] border border-indigo-100 shadow-sm mt-12 space-y-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h3 class="text-2xl font-bold text-indigo-800">Quick Access Patients</h3>
            
            <div class="relative w-full md:w-1/3">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-indigo-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text" id="searchPatientButtons" placeholder="Search by name..." 
                       class="w-full pl-10 pr-4 py-3 bg-indigo-50 border border-indigo-200 rounded-xl focus:ring-2 focus:ring-indigo-800 focus:border-indigo-800 outline-none transition-all text-sm font-medium">
            </div>
        </div>

        <div id="patientButtonsGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($patients as $patient)
                <a href="{{ route('patients.show', $patient['id']) }}"
                   class="patient-card block bg-indigo-50 text-indigo-700 rounded-2xl font-bold p-6 border border-indigo-200 hover:bg-indigo-800 hover:text-white hover:shadow-xl hover:-translate-y-1 transition-all duration-200 group">
                    <div class="flex flex-col items-center justify-center space-y-3">
                        <div class="w-12 h-12 bg-indigo-50 rounded-full flex items-center justify-center shadow-sm group-hover:bg-indigo-700">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <span class="text-center text-sm tracking-tight">{{ $patient['name'] }}</span>
                    </div>
                </a>
            @endforeach
        </div>
        
        <div id="noResults" class="hidden py-12 text-center text-indigo-400 font-medium italic">
            No patients found matching your search.
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchPatientButtons');
        const patientCards = document.querySelectorAll('.patient-card');
        const noResults = document.getElementById('noResults');

        searchInput.addEventListener('input', function() {
            const filter = this.value.toLowerCase().trim();
            let visibleCount = 0;

            patientCards.forEach(card => {
                const name = card.textContent.toLowerCase();
                if (name.includes(filter)) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            noResults.classList.toggle('hidden', visibleCount > 0);
        });
    });
</script>
@endsection