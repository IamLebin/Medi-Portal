@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-12">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-3xl font-bold text-slate-900">Add New Patient</h2>
            <p class="text-slate-500">Fill out the form below to add a new patient to the directory.</p>
        </div>
        <a href="{{ url('/patients') }}" class="px-6 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-slate-700 font-bold hover:bg-white">
            Back to directory
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-100 p-4 text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-100 p-4 text-rose-800">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/patients') }}" method="POST" class="space-y-6 bg-white rounded-[2.5rem] border border-slate-100 p-10 shadow-sm">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="text-sm font-bold text-slate-600">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" required>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-600">Patient ID</label>
                <input type="text" name="patient_id" value="{{ old('patient_id') }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" required>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-600">IC Number</label>
                <input type="text" name="ic_number" value="{{ old('ic_number') }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" required>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-600">Phone Number</label>
                <input type="text" name="phonenumber" value="{{ old('phonenumber') }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            <div>
                <label class="text-sm font-bold text-slate-600">Gender</label>
                <select name="gender" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" required>
                    <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Select gender</option>
                    <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-bold text-slate-600">Date of Birth</label>
                <input type="date" name="dob" value="{{ old('dob') }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" required>
            </div>

            <div class="md:col-span-2">
                <label class="text-sm font-bold text-slate-600">Allergies</label>
                <input type="text" name="allergies" value="{{ old('allergies') }}" class="mt-1 w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. Penicillin, None">
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ url('/patients') }}" class="px-8 py-3 rounded-2xl border border-slate-200 text-slate-600 hover:bg-slate-50">Cancel</a>
            <button type="submit" class="px-8 py-3 rounded-2xl bg-indigo-600 text-white font-bold hover:bg-indigo-700">Create Patient</button>
        </div>
    </form>
</div>
@endsection
