@extends('layouts.report-patient-log')

@section('content')

<div class="bg-indigo-50 p-10 rounded-[2.5rem] border border-indigo-100 shadow-sm mt-8 space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-2xl font-bold text-indigo-800 tracking-tight">Clinical Patient Directory</h3>
            <p class="text-sm text-indigo-400 font-medium">Detailed log of recent patient encounters and report status.</p>
        </div>
        
        <div class="relative w-full md:w-1/3">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-indigo-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </span>
            <input type="text" id="searchPatientTable" placeholder="Filter clinical records..." 
                   class="w-full pl-10 pr-4 py-3 bg-white border border-indigo-200 rounded-xl focus:ring-2 focus:ring-indigo-800 focus:border-indigo-800 outline-none transition-all text-sm font-medium text-indigo-900 placeholder-indigo-300">
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-indigo-100 bg-white">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-indigo-100/50 border-b border-indigo-100">
                    <th class="px-6 py-4 text-[10px] font-bold text-indigo-400 uppercase tracking-widest">Patient Details</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-indigo-400 uppercase tracking-widest text-center">Age</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-indigo-400 uppercase tracking-widest">Last Consultation</th>
                    <th class="px-6 py-4 text-[10px] font-bold text-indigo-400 uppercase tracking-widest text-right">Actions</th>
                </tr>
            </thead>
            <tbody id="patientTableBody">
                @foreach($patients as $patient)
                    <tr class="patient-row hover:bg-indigo-50/50 transition-colors border-b border-indigo-50 last:border-0">
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-800 flex items-center justify-center text-white font-bold text-xs shadow-sm">
                                    {{ substr($patient['name'], 0, 1) }}
                                </div>
                                <a href="{{ route('patients.show', $patient['id']) }}" class="text-sm font-bold text-indigo-900 hover:text-indigo-600 transition-colors">
                                    {{ $patient['name'] }}
                                </a>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-center">
                            <span class="text-sm font-medium text-indigo-700">{{ $patient['age'] }}</span>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-2">
                                <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.4)]"></div>
                                <span class="text-sm font-medium text-indigo-700">{{ $patient['last_visit'] }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <a href="{{ route('reports.patient.show', $patient['id']) }}" 
                               class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-800 text-white rounded-lg text-xs font-bold hover:bg-indigo-900 transition-all shadow-md shadow-indigo-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                View Report
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div id="tableNoResults" class="hidden py-10 text-center space-y-2">
        <p class="text-indigo-400 font-medium italic">No records matching that name.</p>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Logic for Quick Access Buttons (Grid)
        const btnSearch = document.getElementById('searchPatientButtons');
        const patientCards = document.querySelectorAll('.patient-card');
        const gridNoResults = document.getElementById('noResults');

        if(btnSearch) {
            btnSearch.addEventListener('input', function() {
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
                gridNoResults.classList.toggle('hidden', visibleCount > 0);
            });
        }

        // Logic for Clinical Directory (Table)
        const tableSearch = document.getElementById('searchPatientTable');
        const tableRows = document.querySelectorAll('.patient-row');
        const tableNoResults = document.getElementById('tableNoResults');

        if(tableSearch) {
            tableSearch.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                let hasResults = false;

                tableRows.forEach(row => {
                    const name = row.querySelector('a').textContent.toLowerCase();
                    if (name.includes(query)) {
                        row.style.display = '';
                        hasResults = true;
                    } else {
                        row.style.display = 'none';
                    }
                });
                tableNoResults.classList.toggle('hidden', hasResults);
            });
        }
    });
</script>