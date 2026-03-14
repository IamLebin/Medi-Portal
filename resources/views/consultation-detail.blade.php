@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 p-8">
  <div class="max-w-7xl mx-auto space-y-8">
    <!-- Header -->
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-4">
        <a href="{{ route('consultations.index') }}" class="p-3 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
          <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
          </svg>
        </a>
        <div>
          <h1 class="text-3xl font-bold text-slate-900">Consultation Details</h1>
          <p class="text-slate-500 font-medium">Review and manage consultation information</p>
        </div>
      </div>

      <div class="flex gap-3">
        @if($isEditing)
          <form id="consultation-edit-form" method="POST" action="{{ route('consultations.update', $consultation->id) }}" class="inline">
            @csrf
            @method('PUT')
            <input type="hidden" name="data" value="{{ json_encode($editData) }}">
            <button type="submit" class="px-6 py-3 bg-emerald-600 text-white rounded-2xl font-bold hover:bg-emerald-700 transition-colors flex items-center gap-2">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
              Save Changes
            </button>
          </form>
          <a href="{{ route('consultations.show', $consultation->id) }}" class="px-6 py-3 bg-slate-200 text-slate-700 rounded-2xl font-bold hover:bg-slate-300 transition-colors">
            Cancel
          </a>
        @else
          <a href="{{ route('consultations.edit', $consultation->id) }}" class="px-6 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Edit
          </a>
          <button onclick="window.print()" class="px-6 py-3 bg-slate-600 text-white rounded-2xl font-bold hover:bg-slate-700 transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
            </svg>
            Print
          </button>
        @endif
      </div>
    </div>

    <!-- Header Info -->
    <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-wrap items-center justify-between gap-8">
      <div class="flex items-center gap-8">
        <div class="w-24 h-24 bg-indigo-600 rounded-[2rem] flex items-center justify-center text-white text-4xl font-bold shadow-xl shadow-indigo-100">
          {{ substr($consultation->patient->name, 0, 1) . (strpos($consultation->patient->name, ' ') !== false ? substr($consultation->patient->name, strpos($consultation->patient->name, ' ') + 1, 1) : '') }}
        </div>
        <div class="space-y-2">
          <h2 class="text-4xl font-bold text-slate-900 tracking-tight">{{ $consultation->patient->name }}</h2>
          <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-slate-500 font-bold text-sm">
            <span class="flex items-center gap-2">
              <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
              {{ $consultation->patient->gender }}, {{ \Carbon\Carbon::parse($consultation->patient->date_of_birth)->age }} years old
            </span>
            <span class="flex items-center gap-2 text-indigo-600 font-bold tracking-wide">{{ $consultation->patient->contact_number }}</span>
            <span class="flex items-center gap-2">
              @if($consultation->patient->height)
                {{ $consultation->patient->height }}cm
              @endif
              @if($consultation->patient->height && $consultation->patient->weight)
                /
              @endif
              @if($consultation->patient->weight)
                {{ $consultation->patient->weight }}kg
              @endif
            </span>
            @if($isEditing)
              <select form="consultation-edit-form" name="status" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold outline-none focus:ring-2 focus:ring-indigo-500" value="{{ $editData['status'] ?? $consultation->status }}">
                <option value="Completed" {{ ($editData['status'] ?? $consultation->status) == 'Completed' ? 'selected' : '' }}>Completed</option>
                <option value="Follow-up Required" {{ ($editData['status'] ?? $consultation->status) == 'Follow-up Required' ? 'selected' : '' }}>Follow-up Required</option>
                <option value="Pending Results" {{ ($editData['status'] ?? $consultation->status) == 'Pending Results' ? 'selected' : '' }}>Pending Results</option>
              </select>
            @else
              <span class="px-4 py-1.5 rounded-xl text-[10px] font-bold uppercase tracking-widest {{ $consultation->status === 'Completed' ? 'bg-emerald-50 text-emerald-600' : 'bg-indigo-50 text-indigo-600' }}">
                {{ $consultation->status }}
              </span>
            @endif
          </div>
        </div>
      </div>

      <div class="flex gap-12">
        @if($isEditing)
          <div class="space-y-2">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Date</div>
            <input
              type="date"
              form="consultation-edit-form"
              name="date"
              class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm font-bold outline-none focus:ring-2 focus:ring-indigo-500"
              value="{{ $editData['date'] ?? $consultation->consultation_date->format('Y-m-d') }}"
            />
          </div>
          <div class="space-y-2">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Time</div>
            <input
              type="time"
              form="consultation-edit-form"
              name="time"
              class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm font-bold outline-none focus:ring-2 focus:ring-indigo-500"
              value="{{ $editData['time'] ?? $consultation->consultation_date->format('H:i') }}"
            />
          </div>
        @else
          <div class="text-center space-y-1">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Date</div>
            <div class="font-bold text-slate-900 text-lg">{{ $consultation->consultation_date->format('M d, Y') }}</div>
          </div>
          <div class="text-center space-y-1">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Time</div>
            <div class="font-bold text-slate-900 text-lg">{{ $consultation->consultation_date->format('H:i') }}</div>
          </div>
          <div class="text-center space-y-1">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Duration</div>
            <div class="font-bold text-slate-900 text-lg">{{ $consultation->duration ?? '30 min' }}</div>
          </div>
        @endif
      </div>
    </div>

    @if($consultation->patient->allergies)
      <div class="bg-rose-50 border border-rose-100 p-8 rounded-[2rem] flex items-center gap-6">
        <div class="w-14 h-14 bg-rose-100 rounded-2xl flex items-center justify-center text-rose-600">
          <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
          </svg>
        </div>
        <div class="space-y-1">
          <div class="text-rose-900 font-bold text-xl">Known Allergies</div>
          <div class="text-rose-600 font-bold uppercase tracking-wider text-sm">{{ $consultation->patient->allergies }}</div>
        </div>
      </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-8">
      <!-- Main Content -->
      <div class="lg:col-span-2 space-y-8">
        <!-- Chief Complaint & Vitals -->
        <div class="grid md:grid-cols-2 gap-8">
          <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm">
            <div class="flex items-center gap-3 mb-6">
              <div class="w-10 h-10 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
              </div>
              <h3 class="text-xl font-bold text-slate-900">Chief Complaint</h3>
            </div>
            @if($isEditing)
              <input
                type="text"
                form="consultation-edit-form"
                name="chief_complaint"
                class="w-full p-5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 font-bold text-slate-900"
                value="{{ $editData['chief_complaint'] ?? $consultation->chief_complaint }}"
              />
            @else
              <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm font-bold text-slate-900 text-lg">
                {{ $consultation->chief_complaint ?? 'No chief complaint recorded.' }}
              </div>
            @endif
          </div>

          <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm">
            <div class="flex items-center gap-3 mb-6">
              <div class="w-10 h-10 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
              </div>
              <h3 class="text-xl font-bold text-slate-900">Vitals</h3>
            </div>
            <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm grid grid-cols-3 gap-6">
              <div class="text-center space-y-1">
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">BP</div>
                @if($isEditing)
                  <input
                    type="text"
                    form="consultation-edit-form"
                    name="blood_pressure"
                    class="w-full p-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-center outline-none focus:ring-2 focus:ring-indigo-500 font-bold"
                    value="{{ $editData['blood_pressure'] ?? $consultation->blood_pressure }}"
                  />
                @else
                  <div class="font-bold text-slate-900 text-lg">{{ $consultation->blood_pressure ?? '—' }}</div>
                @endif
              </div>
              <div class="text-center space-y-1">
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">HR</div>
                @if($isEditing)
                  <input
                    type="text"
                    form="consultation-edit-form"
                    name="heart_rate"
                    class="w-full p-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-center outline-none focus:ring-2 focus:ring-indigo-500 font-bold"
                    value="{{ $editData['heart_rate'] ?? $consultation->heart_rate }}"
                  />
                @else
                  <div class="font-bold text-slate-900 text-lg">{{ $consultation->heart_rate ?? '—' }}</div>
                @endif
              </div>
              <div class="text-center space-y-1">
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Temp</div>
                @if($isEditing)
                  <input
                    type="text"
                    form="consultation-edit-form"
                    name="temperature"
                    class="w-full p-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-center outline-none focus:ring-2 focus:ring-indigo-500 font-bold"
                    value="{{ $editData['temperature'] ?? $consultation->temperature }}"
                  />
                @else
                  <div class="font-bold text-slate-900 text-lg">{{ $consultation->temperature ?? '—' }}</div>
                @endif
              </div>
            </div>
          </div>
        </div>

        <!-- SOAP Notes Section -->
        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900">Structured SOAP Notes</h3>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-3">
              <div class="text-sm font-bold text-slate-600 uppercase tracking-widest">Subjective</div>
              @if($isEditing)
                <textarea
                  form="consultation-edit-form"
                  name="soap_subjective"
                  class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 min-h-[120px] font-medium text-slate-700"
                  placeholder="Patient's reported symptoms and concerns..."
                >{{ $editData['soap_subjective'] ?? $consultation->soap_subjective }}</textarea>
              @else
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 font-medium text-slate-700 min-h-[120px]">
                  {{ $consultation->soap_subjective ?? 'No subjective notes recorded.' }}
                </div>
              @endif
            </div>
            <div class="space-y-3">
              <div class="text-sm font-bold text-slate-600 uppercase tracking-widest">Objective</div>
              @if($isEditing)
                <textarea
                  form="consultation-edit-form"
                  name="soap_objective"
                  class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 min-h-[120px] font-medium text-slate-700"
                  placeholder="Clinical observations and measurements..."
                >{{ $editData['soap_objective'] ?? $consultation->soap_objective }}</textarea>
              @else
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 font-medium text-slate-700 min-h-[120px]">
                  {{ $consultation->soap_objective ?? 'No objective notes recorded.' }}
                </div>
              @endif
            </div>
            <div class="space-y-3">
              <div class="text-sm font-bold text-slate-600 uppercase tracking-widest">Assessment</div>
              @if($isEditing)
                <textarea
                  form="consultation-edit-form"
                  name="soap_assessment"
                  class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 min-h-[120px] font-medium text-slate-700"
                  placeholder="Diagnosis and clinical assessment..."
                >{{ $editData['soap_assessment'] ?? $consultation->soap_assessment }}</textarea>
              @else
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 font-medium text-slate-700 min-h-[120px]">
                  {{ $consultation->soap_assessment ?? 'No assessment recorded.' }}
                </div>
              @endif
            </div>
            <div class="space-y-3">
              <div class="text-sm font-bold text-slate-600 uppercase tracking-widest">Plan</div>
              @if($isEditing)
                <textarea
                  form="consultation-edit-form"
                  name="soap_plan"
                  class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 min-h-[120px] font-medium text-slate-700"
                  placeholder="Treatment plan and follow-up..."
                >{{ $editData['soap_plan'] ?? $consultation->soap_plan }}</textarea>
              @else
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 font-medium text-slate-700 min-h-[120px]">
                  {{ $consultation->soap_plan ?? 'No plan recorded.' }}
                </div>
              @endif
            </div>
          </div>
        </div>

        <!-- Doctor Notes -->
        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900">Doctor Notes</h3>
          </div>
          @if($isEditing)
            <textarea
              form="consultation-edit-form"
              name="doctor_notes"
              class="w-full p-8 bg-slate-50 border border-slate-200 rounded-[2rem] outline-none focus:ring-2 focus:ring-indigo-500 min-h-[250px] font-medium text-slate-700 leading-relaxed"
              placeholder="Additional clinical notes and observations..."
            >{{ $editData['doctor_notes'] ?? $consultation->doctor_notes }}</textarea>
          @else
            <div class="bg-white p-10 rounded-[2rem] text-slate-700 leading-relaxed whitespace-pre-wrap border border-slate-100 shadow-sm font-medium">
              {{ $consultation->doctor_notes ?? 'No clinical notes recorded.' }}
            </div>
          @endif
        </div>

        <!-- Consultation Transcript -->
        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900">Consultation Transcript</h3>
          </div>
          @if($isEditing)
            <textarea
              form="consultation-edit-form"
              name="transcript"
              class="w-full p-8 bg-slate-50 border border-slate-200 rounded-[2rem] outline-none focus:ring-2 focus:ring-indigo-500 min-h-[250px] italic font-medium text-slate-600 leading-relaxed"
              placeholder="AI-generated consultation transcript..."
            >{{ $editData['transcript'] ?? $consultation->transcript }}</textarea>
          @else
            <div class="bg-slate-50 p-10 rounded-[2rem] text-slate-600 leading-relaxed whitespace-pre-wrap border border-slate-100 italic font-medium">
              "{{ $consultation->transcript ?? 'No transcript available for this consultation.' }}"
            </div>
          @endif
        </div>
      </div>

      <!-- Sidebar Content -->
      <div class="space-y-8">
        <!-- Identified Symptoms -->
        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900">Identified Symptoms</h3>
          </div>
          @if($isEditing)
            <textarea
              form="consultation-edit-form"
              name="symptoms"
              class="w-full p-6 bg-slate-50 border border-slate-200 rounded-[2rem] outline-none focus:ring-2 focus:ring-indigo-500 min-h-[150px] font-bold text-indigo-900"
              placeholder="List identified symptoms, separated by commas..."
            >{{ $editData['symptoms'] ?? $consultation->symptoms }}</textarea>
          @else
            <div class="bg-indigo-50/50 p-8 rounded-[2rem] border border-indigo-100">
              <div class="space-y-4">
                @if($consultation->symptoms)
                  @foreach(explode(',', $consultation->symptoms) as $symptom)
                    <div class="flex items-center gap-3 text-indigo-900 font-bold">
                      <div class="w-2.5 h-2.5 bg-indigo-600 rounded-full shadow-sm shadow-indigo-200"></div>
                      {{ trim($symptom) }}
                    </div>
                  @endforeach
                @else
                  <p class="text-indigo-400 text-sm italic font-bold">No symptoms identified.</p>
                @endif
              </div>
            </div>
          @endif
        </div>

        <!-- Attachments -->
        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900">Attachments</h3>
          </div>
          <div class="space-y-4">
            @if($consultation->attachments && count($consultation->attachments) > 0)
              @foreach($consultation->attachments as $attachment)
                <div class="p-5 bg-white border border-slate-100 rounded-[1.5rem] flex items-center justify-between group cursor-pointer hover:border-indigo-400 transition-all shadow-sm">
                  <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-400 group-hover:text-indigo-600 group-hover:bg-indigo-50 transition-all">
                      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                      </svg>
                    </div>
                    <div>
                      <div class="text-sm font-bold text-slate-900">{{ $attachment->filename }}</div>
                      <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ number_format($attachment->size / 1024 / 1024, 1) }} MB • {{ strtoupper($attachment->type) }}</div>
                    </div>
                  </div>
                  <a href="{{ route('attachments.download', $attachment->id) }}" class="text-slate-300 group-hover:text-indigo-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                  </a>
                </div>
              @endforeach
            @else
              <div class="text-center py-8 text-slate-400">
                <svg class="w-12 h-12 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-sm font-medium">No attachments available</p>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection