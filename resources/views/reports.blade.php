@extends('layouts.app')

@section('content')
<div class="space-y-8">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div class="space-y-1">
            <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Reports & Analytics</h2>
            <p class="text-slate-500 font-medium">Clinical performance metrics and AI-generated insights</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('reports.export') }}" class="flex items-center gap-2 px-8 py-2.5 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100">
                Export All PDFs
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        
        <!-- Consultations Today -->
        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm space-y-6 hover:shadow-md transition-all group">
            <span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">CONSULTATIONS TODAY</span>
            <p class="text-4xl font-bold text-slate-900 tracking-tight">{{ $consultationsToday }}</p>
        </div>

        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm space-y-6 hover:shadow-md transition-all group">
            <span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">TOTAL CONSULTATIONS</span>
            <p class="text-4xl font-bold text-slate-900 tracking-tight">{{ $totalConsultations }}</p>
        </div>
        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm space-y-6 hover:shadow-md transition-all group">
            <span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">COMPLETION RATE</span>
            <p class="text-4xl font-bold text-slate-900 tracking-tight">{{ $completionRate }}%</p>
        </div>
    </div>

    <!-- Consultation Categories -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-8">
            <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Consultation Categories</h3>
            <div class="space-y-4">
                @foreach($categories as $category => $count)
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-slate-700 text-sm">{{ $category }}</span>
                        <span class="font-bold text-slate-900 text-sm">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Patient List Table -->
    <div class="bg-white p-6 rounded-2xl shadow-sm">
        <div class="flex justify-between mb-4">
            <input type="text" id="searchPatient" placeholder="Search patient..." class="border p-2 rounded-md w-1/3">
        </div>
        <table class="w-full table-auto border-collapse border border-slate-200">
            <thead class="bg-slate-100">
                <tr>
                    <th class="border px-4 py-2">Patient Name</th>
                    <th class="border px-4 py-2">Age</th>
                    <th class="border px-4 py-2">Last Visit</th>
                    <th class="border px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody id="patientTable">
                @foreach($patients as $patient)
                    <tr class="hover:bg-slate-50">
                        <td class="border px-4 py-2">
                            <a href="{{ route('patients.show', $patient['id']) }}" class="text-indigo-600 hover:underline">
                                {{ $patient['name'] }}
                            </a>
                        </td>
                        <td class="border px-4 py-2">{{ $patient['age'] }}</td>
                        <td class="border px-4 py-2">{{ $patient['last_visit'] }}</td>
                        <td class="border px-4 py-2">
                            <a href="{{ route('reports.patient.show', $patient['id']) }}" class="text-green-600 hover:underline">View Report</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Quick Access Patients Buttons Section -->
    <div class="bg-white p-6 rounded-2xl shadow-sm mt-12">
        <h3 class="text-2xl font-bold text-slate-900 mb-6">Quick Access Patients</h3>
        <input type="text" id="searchPatientButtons" placeholder="Search patients..." class="border p-2 rounded-md w-1/3 mb-4">

        <div id="patientButtons" class="flex flex-wrap gap-4">
            @foreach($patients as $patient)
                <a href="{{ route('patients.show', $patient['id']) }}"
                   class="px-6 py-3 bg-indigo-50 text-indigo-600 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-all border border-indigo-100 shadow-sm">
                    {{ $patient['name'] }}
                </a>
            @endforeach
        </div>
    </div>

</div>

<script>
    const searchInput = document.getElementById('searchPatient');
    searchInput.addEventListener('input', function() {
        const filter = searchInput.value.toLowerCase();
        document.querySelectorAll('#patientTable tr').forEach(row => {
            const name = row.cells[0].innerText.toLowerCase();
            row.style.display = name.includes(filter) ? '' : 'none';
        });
    });

    const searchBtnInput = document.getElementById('searchPatientButtons');
    searchBtnInput.addEventListener('input', function() {
        const filter = searchBtnInput.value.toLowerCase();
        document.querySelectorAll('#patientButtons a').forEach(btn => {
            btn.style.display = btn.innerText.toLowerCase().includes(filter) ? '' : 'none';
        });
    });
</script>
@endsection