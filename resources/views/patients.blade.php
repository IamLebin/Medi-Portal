@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1">
            <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Patient Directory</h2>
            <p class="text-slate-500 font-medium">Manage and review patient clinical records</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="p-3 bg-white border border-slate-200 rounded-2xl text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </button>
            <button type="button" onclick="document.getElementById('add-patient-modal').classList.remove('hidden')" class="bg-indigo-600 text-white px-8 py-3.5 rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                </svg>
                Add New Patient
            </button>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="flex flex-col md:flex-row gap-4">
        <div class="relative flex-1">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <input
                type="text"
                placeholder="Search by name, ID, or contact..."
                class="w-full pl-12 pr-4 py-4 bg-white border border-slate-200 rounded-[1.5rem] text-sm focus:ring-2 focus:ring-indigo-500 outline-none shadow-sm"
                name="search"
                value="{{ request('search') }}"
            />
        </div>
        <button class="flex items-center gap-2 px-6 py-4 bg-white border border-slate-200 rounded-[1.5rem] text-slate-600 font-bold text-sm hover:bg-slate-50 transition-all shadow-sm">
            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
            </svg>
            Filters
        </button>
        <button class="flex items-center gap-2 px-6 py-4 bg-white border border-slate-200 rounded-[1.5rem] text-slate-600 font-bold text-sm hover:bg-slate-50 transition-all shadow-sm">
            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
            </svg>
            Sort
        </button>
    </div>

    <!-- Patients Table -->
    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        @if(collect($patients)->isEmpty())
            <div class="p-24 text-center space-y-4">
                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto">
                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <div class="space-y-1">
                    <p class="text-slate-900 font-bold text-lg">No patients found</p>
                    <p class="text-slate-500">Try adjusting your search or filters</p>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-50">
                            <th class="px-10 py-6">PATIENT NAME</th>
                            <th class="px-10 py-6">DOB / GENDER</th>
                            <th class="px-10 py-6">CONTACT</th>
                            <th class="px-10 py-6">VITALS</th>
                            <th class="px-10 py-6">ALLERGIES</th>
                            <th class="px-10 py-6 text-right">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach(collect($patients) as $patient)
                            <tr
                                class="group hover:bg-slate-50/50 transition-colors cursor-pointer"
                                onclick="window.location='{{ route('patients.show', $patient['id']) }}'"
                            >
                                <td class="px-10 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 font-bold group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                            @php $initials = collect(explode(' ', $patient['name']))->map(fn($name) => strtoupper(substr($name, 0, 1)))->join(''); @endphp
                                            {{ $initials }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900">{{ $patient['name'] }}</div>
                                            <div class="text-xs text-slate-400 font-bold tracking-wider">ID: #{{ $patient['display_id'] ?? str_pad($patient['id'], 4, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-10 py-6">
                                    <div class="text-sm font-bold text-slate-700">{{ \Carbon\Carbon::parse($patient['last_visit'])->subYears($patient['age'])->format('M j, Y') }}</div>
                                    <div class="text-xs text-slate-400 font-medium">{{ $patient['gender'] }}</div>
                                </td>
                                <td class="px-10 py-6">
                                    <div class="text-sm font-bold text-slate-700">{{ $patient['phone'] ?? '—' }}</div>
                                </td>
                                <td class="px-10 py-6">
                                    <div class="text-sm font-bold text-slate-700">
                                        {{ $patient['height'] ?? '—' }} / {{ $patient['weight'] ?? '—' }}
                                    </div>
                                </td>
                                <td class="px-10 py-6">
                                    @if($patient['allergies'] && $patient['allergies'] !== 'None')
                                        <span class="px-3 py-1 bg-rose-50 text-rose-600 text-[10px] font-bold uppercase rounded-lg border border-rose-100">
                                            {{ $patient['allergies'] }}
                                        </span>
                                    @else
                                        <span class="text-slate-300 text-xs font-bold">—</span>
                                    @endif
                                </td>
                                <td class="px-10 py-6 text-right">
                                    <a href="{{ route('patients.show', $patient['id']) }}" class="p-2 inline-flex text-slate-300 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all" onclick="event.stopPropagation()">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div id="add-patient-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4" onclick="if(event.target===this){this.classList.add('hidden')}">
        <div class="bg-white p-8 rounded-[2rem] max-w-md w-full mx-4 space-y-6" onclick="event.stopPropagation()">
            <h3 class="text-xl font-bold text-slate-900">Add New Patient</h3>

            <form method="POST" action="{{ route('patients.store') }}" class="space-y-4">
                @csrf
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Full Name</label>
                    <input
                        type="text"
                        name="name"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="Enter patient name"
                        required
                    />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Date of Birth</label>
                        <input
                            type="date"
                            name="dob"
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        />
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700">Gender</label>
                        <select name="gender" class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none" required>
                            <option>Male</option>
                            <option>Female</option>
                            <option>Other</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">IC Number</label>
                    <input
                        type="text"
                        name="ic_number"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="e.g. 901234-56-7890"
                    />
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Phone Number</label>
                    <input
                        type="tel"
                        name="contact"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="e.g. +60 12-345 6789"
                        required
                    />
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700">Allergies</label>
                    <input
                        type="text"
                        name="allergies"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-100 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none"
                        placeholder="Optional"
                    />
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <button
                        type="button"
                        onclick="document.getElementById('add-patient-modal').classList.add('hidden')"
                        class="px-6 py-2 bg-slate-100 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-200 transition-all"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="px-6 py-2 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 transition-all"
                    >
                        Add Patient
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection