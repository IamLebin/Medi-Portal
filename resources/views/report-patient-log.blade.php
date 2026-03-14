@extends('layouts.report-patient-log')

@section('content')

<div class="mb-6">
    <a href="{{ route('reports') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-indigo-100 rounded-xl text-sm font-bold text-indigo-700 hover:bg-indigo-50 transition-all">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Back to Reports
    </a>
</div>

<div class="bg-indigo-50 p-10 rounded-[2.5rem] border border-indigo-100 shadow-sm mt-8 space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h3 class="text-2xl font-bold text-indigo-800 tracking-tight">Clinical Patient Directory</h3>
            <p class="text-sm text-indigo-400 font-medium">Detailed log of recent patient encounters and report status.</p>
        </div>

        <div class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
            <div class="relative w-full md:w-72">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-indigo-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input
                    type="text"
                    id="searchPatientTable"
                    placeholder="Filter by patient name..."
                    class="w-full pl-10 pr-4 py-3 bg-white border border-indigo-200 rounded-xl focus:ring-2 focus:ring-indigo-800 focus:border-indigo-800 outline-none text-sm font-medium text-indigo-900 placeholder-indigo-300">
            </div>

            <div class="relative w-full md:w-56">
                <input
                    type="date"
                    id="filterConsultationDate"
                    class="w-full pl-4 pr-4 py-3 bg-white border border-indigo-200 rounded-xl focus:ring-2 focus:ring-indigo-800 focus:border-indigo-800 outline-none text-sm font-medium text-indigo-900 cursor-pointer">
            </div>

            <button
                id="clearFiltersBtn"
                type="button"
                class="px-5 py-3 bg-indigo-800 text-white rounded-xl text-sm font-bold hover:bg-indigo-900 transition-all shadow-md shadow-indigo-100">
                Clear
            </button>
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
                    @php
                        $lastVisitFormatted = !empty($patient['last_visit'])
                            ? \Carbon\Carbon::parse($patient['last_visit'])->format('Y-m-d')
                            : '';
                    @endphp
                    <tr class="patient-row hover:bg-indigo-50/50 transition-colors border-b border-indigo-50 last:border-0"
                        data-name="{{ strtolower($patient['name']) }}"
                        data-date="{{ $lastVisitFormatted }}">
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-indigo-800 flex items-center justify-center text-white font-bold text-xs">
                                    {{ substr($patient['name'], 0, 1) }}
                                </div>
                                <a href="{{ route('patients.show', $patient['id']) }}" class="text-sm font-bold text-indigo-900 hover:text-indigo-600">
                                    {{ $patient['name'] }}
                                </a>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-center">
                            <span class="text-sm font-medium text-indigo-700">{{ $patient['age'] }}</span>
                        </td>
                        <td class="px-6 py-5">
                            <span class="text-sm font-medium text-indigo-700">{{ $lastVisitFormatted ?: '—' }}</span>
                        </td>
                        <td class="px-6 py-5 text-right">
                            <a href="{{ route('reports.patient.show', $patient['id']) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-800 text-white rounded-lg text-xs font-bold hover:bg-indigo-900">
                                View Report
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div id="tableNoResults" class="hidden py-10 text-center">
        <p class="text-indigo-400 italic font-medium">No matching patients found.</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const nameInput = document.getElementById('searchPatientTable');
    const dateInput = document.getElementById('filterConsultationDate');
    const clearBtn = document.getElementById('clearFiltersBtn');
    const rows = document.querySelectorAll('.patient-row');
    const noResults = document.getElementById('tableNoResults');

    function applyFilters() {
        const nameQuery = (nameInput?.value || '').toLowerCase().trim();
        const dateQuery = dateInput?.value || '';
        let visible = 0;

        rows.forEach((row) => {
            const name = row.dataset.name || '';
            const date = row.dataset.date || '';
            const matchesName = name.includes(nameQuery);
            const matchesDate = !dateQuery || date === dateQuery;

            if (matchesName && matchesDate) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });

        noResults.classList.toggle('hidden', visible > 0);
    }

    function clearFilters() {
        if (nameInput) nameInput.value = '';
        if (dateInput) dateInput.value = '';
        applyFilters();
    }

    nameInput?.addEventListener('input', applyFilters);
    dateInput?.addEventListener('change', applyFilters);
    clearBtn?.addEventListener('click', clearFilters);
});
</script>

@endsection