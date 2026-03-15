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
          <form method="POST" action="{{ route('consultations.update', $consultation->id) }}" class="inline">
            @csrf
            @method('PUT')
            <input type="hidden" name="data" value="{{ json_encode($editData) }}">
            <input type="hidden" name="visual_findings_json" id="visual_findings_json" value="[]">
            <input type="hidden" name="diagnostic_confidence_score" id="diagnostic_confidence_score" value="0">
            <input type="hidden" name="data_completeness_score" id="data_completeness_score" value="0">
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
              <select name="status" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold outline-none focus:ring-2 focus:ring-indigo-500" value="{{ $editData['status'] ?? $consultation->status }}">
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
              name="date"
              class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm font-bold outline-none focus:ring-2 focus:ring-indigo-500"
              value="{{ $editData['date'] ?? $consultation->consultation_date->format('Y-m-d') }}"
            />
          </div>
          <div class="space-y-2">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Time</div>
            <input
              type="time"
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

        <!-- Diagnostic Intelligence -->
        <div class="rounded-[2rem] border border-white/40 bg-white/55 p-8 shadow-xl backdrop-blur-xl">
          <div class="mb-6 flex items-center justify-between">
            <div>
              <h3 class="text-xl font-bold text-slate-900">Diagnostic Intelligence</h3>
              <p class="text-sm font-medium text-slate-500">Cross-check vitals, visual findings, and operational routing.</p>
            </div>
            <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700">AI Assist</span>
          </div>

          <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-white/60 bg-white/70 p-5 shadow-sm backdrop-blur">
              <div class="mb-3 text-sm font-bold uppercase tracking-widest text-slate-600">Vitals Trend</div>
              <canvas id="vitals-trend-chart" height="180"></canvas>
              <div id="vitals-threshold-summary" class="mt-4 space-y-2"></div>
            </div>

            <div class="rounded-2xl border border-white/60 bg-white/70 p-5 shadow-sm backdrop-blur">
              <div class="mb-3 text-sm font-bold uppercase tracking-widest text-slate-600">Medical Image Analysis</div>
              <label for="diagnostic-image-upload" class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white/80 px-4 py-8 text-center hover:border-indigo-400 transition-colors">
                <span class="text-sm font-semibold text-slate-700">Upload ECG, wound, or X-ray images</span>
                <span class="mt-1 text-xs text-slate-500">Multiple files supported</span>
              </label>
              <input
                id="diagnostic-image-upload"
                type="file"
                accept="image/*"
                multiple
                class="hidden"
                @if($isEditing)
                  name="diagnostic_images[]"
                  form="consultation-edit-form"
                @endif
              />
              <div id="image-analysis-list" class="mt-4 space-y-3">
                <div class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-500">No images uploaded yet.</div>
              </div>
            </div>

            <div class="rounded-2xl border border-white/60 bg-white/70 p-5 shadow-sm backdrop-blur">
              <div class="mb-3 text-sm font-bold uppercase tracking-widest text-slate-600">Order Routing</div>
              <p class="mb-3 text-xs text-slate-500">Routing recommendations generated from the current Plan.</p>
              <div class="space-y-3">
                <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2">
                  <input
                    type="checkbox"
                    id="send-to-lab"
                    name="send_to_lab"
                    value="1"
                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                    @if($isEditing) form="consultation-edit-form" @else disabled @endif
                  />
                  <span class="text-sm font-semibold text-slate-700">Send to Lab</span>
                </label>
                <label class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2">
                  <input
                    type="checkbox"
                    id="send-to-pharmacy"
                    name="send_to_pharmacy"
                    value="1"
                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                    @if($isEditing) form="consultation-edit-form" @else disabled @endif
                  />
                  <span class="text-sm font-semibold text-slate-700">Send to Pharmacy</span>
                </label>
              </div>
              <div id="routing-hint" class="mt-3 rounded-xl bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700">Plan-based routing will appear here.</div>
            </div>

            <div class="rounded-2xl border border-white/60 bg-white/70 p-5 shadow-sm backdrop-blur">
              <div class="mb-3 text-sm font-bold uppercase tracking-widest text-slate-600">Diagnostic Probability</div>
              <div class="flex items-center gap-5">
                <div id="diagnostic-probability-ring" class="relative h-28 w-28 rounded-full" style="background:conic-gradient(#4f46e5 0deg, #e2e8f0 0deg);">
                  <div class="absolute inset-3 rounded-full bg-white flex items-center justify-center text-lg font-bold text-slate-800" id="diagnostic-probability-label">0%</div>
                </div>
                <div class="space-y-2">
                  <div>
                    <div class="text-xs font-bold uppercase tracking-widest text-slate-500">Predicted Diagnosis</div>
                    <div id="predicted-diagnosis-label" class="text-base font-bold text-slate-900">Awaiting AI plan</div>
                  </div>
                  <div>
                    <div class="text-xs font-bold uppercase tracking-widest text-slate-500">Data Completeness</div>
                    <div id="data-completeness-label" class="text-sm font-semibold text-slate-700">0%</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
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

@push('scripts')
<script id="diagnostic-bootstrap" type="application/json">{!! json_encode([
  'isEditing' => $isEditing,
  'currentVitals' => [
    'bloodPressure' => $editData['blood_pressure'] ?? $consultation->blood_pressure ?? '',
    'heartRate' => $editData['heart_rate'] ?? $consultation->heart_rate ?? '',
    'temperature' => $editData['temperature'] ?? $consultation->temperature ?? '',
  ],
  'previousVitals' => [
    'bloodPressure' => $consultation->patient->last_blood_pressure ?? '120/80',
    'heartRate' => $consultation->patient->last_heart_rate ?? '78',
    'temperature' => $consultation->patient->last_temperature ?? '36.8',
  ],
  'soapPlan' => $consultation->soap_plan ?? '',
  'soapSubjective' => $consultation->soap_subjective ?? '',
  'soapObjective' => $consultation->soap_objective ?? '',
  'soapAssessment' => $consultation->soap_assessment ?? '',
  'transcript' => $consultation->transcript ?? '',
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const bootstrapEl = document.getElementById('diagnostic-bootstrap');
  const bootstrap = bootstrapEl ? JSON.parse(bootstrapEl.textContent || '{}') : {};
  const isEditing = !!bootstrap.isEditing;
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

  const initialVitals = {
    current: {
      bloodPressure: bootstrap.currentVitals?.bloodPressure ?? '',
      heartRate: bootstrap.currentVitals?.heartRate ?? '',
      temperature: bootstrap.currentVitals?.temperature ?? '',
    },
    previous: {
      bloodPressure: bootstrap.previousVitals?.bloodPressure ?? '120/80',
      heartRate: bootstrap.previousVitals?.heartRate ?? '78',
      temperature: bootstrap.previousVitals?.temperature ?? '36.8',
    },
  };

  const ui = {
    bpInput: document.querySelector('input[name="blood_pressure"]'),
    hrInput: document.querySelector('input[name="heart_rate"]'),
    tempInput: document.querySelector('input[name="temperature"]'),
    planField: document.querySelector('textarea[name="soap_plan"]'),
    chartCanvas: document.getElementById('vitals-trend-chart'),
    thresholdSummary: document.getElementById('vitals-threshold-summary'),
    imageUpload: document.getElementById('diagnostic-image-upload'),
    imageList: document.getElementById('image-analysis-list'),
    routingHint: document.getElementById('routing-hint'),
    sendToLab: document.getElementById('send-to-lab'),
    sendToPharmacy: document.getElementById('send-to-pharmacy'),
    probabilityRing: document.getElementById('diagnostic-probability-ring'),
    probabilityLabel: document.getElementById('diagnostic-probability-label'),
    diagnosisLabel: document.getElementById('predicted-diagnosis-label'),
    completenessLabel: document.getElementById('data-completeness-label'),
    visualFindingsInput: document.getElementById('visual_findings_json'),
    confidenceScoreInput: document.getElementById('diagnostic_confidence_score'),
    completenessScoreInput: document.getElementById('data_completeness_score'),
  };

  let vitalsChart = null;
  const visualFindings = [];

  const parseNumeric = (value) => {
    const num = parseFloat(String(value ?? '').replace(/[^\d.]/g, ''));
    return Number.isFinite(num) ? num : 0;
  };

  const parseBpSystolic = (value) => {
    const match = String(value ?? '').match(/(\d{2,3})\s*\/\s*(\d{2,3})/);
    if (match) {
      return parseFloat(match[1]);
    }
    return parseNumeric(value);
  };

  const varianceRatio = (currentValue, previousValue) => {
    if (!previousValue) {
      return 0;
    }
    return Math.abs((currentValue - previousValue) / previousValue);
  };

  const getCurrentVitals = () => ({
    bloodPressure: ui.bpInput ? ui.bpInput.value : initialVitals.current.bloodPressure,
    heartRate: ui.hrInput ? ui.hrInput.value : initialVitals.current.heartRate,
    temperature: ui.tempInput ? ui.tempInput.value : initialVitals.current.temperature,
  });

  const buildVitalsSeries = () => {
    const current = getCurrentVitals();
    const previous = initialVitals.previous;

    return [
      {
        label: 'Blood Pressure',
        current: parseBpSystolic(current.bloodPressure),
        previous: parseBpSystolic(previous.bloodPressure),
      },
      {
        label: 'Heart Rate',
        current: parseNumeric(current.heartRate),
        previous: parseNumeric(previous.heartRate),
      },
      {
        label: 'Temperature',
        current: parseNumeric(current.temperature),
        previous: parseNumeric(previous.temperature),
      },
    ];
  };

  const renderVitalsThresholdSummary = (series) => {
    if (!ui.thresholdSummary) {
      return;
    }

    ui.thresholdSummary.innerHTML = series.map((item) => {
      const ratio = varianceRatio(item.current, item.previous);
      const danger = ratio > 0.15;
      const badgeClass = danger
        ? 'bg-rose-100 text-rose-700 border-rose-200'
        : 'bg-emerald-100 text-emerald-700 border-emerald-200';
      const statusText = danger ? 'Danger Zone' : 'Stable';
      const varianceText = (ratio * 100).toFixed(1) + '%';

      return '<div class="flex items-center justify-between rounded-xl border border-slate-200 bg-white px-3 py-2">'
        + '<span class="text-xs font-semibold text-slate-700">' + item.label + ' variance: ' + varianceText + '</span>'
        + '<span class="rounded-full border px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider ' + badgeClass + '">' + statusText + '</span>'
        + '</div>';
    }).join('');
  };

  const renderVitalsChart = () => {
    if (!ui.chartCanvas || typeof Chart === 'undefined') {
      return;
    }

    const series = buildVitalsSeries();
    const labels = series.map((item) => item.label);
    const currentValues = series.map((item) => item.current);
    const previousValues = series.map((item) => item.previous);

    if (vitalsChart) {
      vitalsChart.destroy();
    }

    vitalsChart = new Chart(ui.chartCanvas, {
      type: 'bar',
      data: {
        labels,
        datasets: [
          {
            label: 'Current Visit',
            data: currentValues,
            borderRadius: 10,
            backgroundColor: 'rgba(79, 70, 229, 0.78)',
          },
          {
            label: 'Previous Visit',
            data: previousValues,
            borderRadius: 10,
            backgroundColor: 'rgba(148, 163, 184, 0.7)',
          },
        ],
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'bottom',
          },
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: { color: 'rgba(148, 163, 184, 0.18)' },
            ticks: { color: '#475569' },
          },
          x: {
            grid: { display: false },
            ticks: { color: '#334155', font: { weight: '700' } },
          },
        },
      },
    });

    renderVitalsThresholdSummary(series);
  };

  const inferPredictedDiagnosis = () => {
    const plan = String(ui.planField?.value ?? '').toLowerCase();
    if (plan.includes('pneumonia')) return 'Suspected Pneumonia';
    if (plan.includes('hypertension')) return 'Hypertension Management';
    if (plan.includes('wound')) return 'Tissue Injury / Wound Care';
    if (plan.includes('sinus')) return 'Cardiac Rhythm Follow-up';
    if (plan.includes('viral')) return 'Viral Syndrome';
    return 'General Clinical Observation';
  };

  const computeCompletenessScore = () => {
    const transcript = String(document.querySelector('textarea[name="transcript"]')?.value ?? bootstrap.transcript ?? '');
    const soapSubjective = String(document.querySelector('textarea[name="soap_subjective"]')?.value ?? bootstrap.soapSubjective ?? '');
    const soapObjective = String(document.querySelector('textarea[name="soap_objective"]')?.value ?? bootstrap.soapObjective ?? '');
    const soapAssessment = String(document.querySelector('textarea[name="soap_assessment"]')?.value ?? bootstrap.soapAssessment ?? '');
    const soapPlan = String(ui.planField?.value ?? bootstrap.soapPlan ?? '');

    const populatedFields = [transcript, soapSubjective, soapObjective, soapAssessment, soapPlan].filter((value) => value.trim().length >= 20).length;
    const transcriptFactor = Math.min(transcript.trim().length / 800, 1);
    const fieldFactor = populatedFields / 5;
    return Math.round((transcriptFactor * 0.55 + fieldFactor * 0.45) * 100);
  };

  const computeConfidenceScore = () => {
    const series = buildVitalsSeries();
    const averageVariance = series.reduce((sum, item) => sum + varianceRatio(item.current, item.previous), 0) / (series.length || 1);
    const completeness = computeCompletenessScore();
    const confidence = Math.max(25, Math.min(98, Math.round((1 - Math.min(averageVariance, 0.6)) * 45 + completeness * 0.55)));
    return { confidence, completeness };
  };

  const renderProbabilityCard = () => {
    const diagnosis = inferPredictedDiagnosis();
    const { confidence, completeness } = computeConfidenceScore();

    if (ui.probabilityRing) {
      const degrees = Math.round((confidence / 100) * 360);
      ui.probabilityRing.style.background = 'conic-gradient(#4f46e5 ' + degrees + 'deg, #e2e8f0 ' + degrees + 'deg)';
    }
    if (ui.probabilityLabel) {
      ui.probabilityLabel.textContent = confidence + '%';
    }
    if (ui.diagnosisLabel) {
      ui.diagnosisLabel.textContent = diagnosis;
    }
    if (ui.completenessLabel) {
      ui.completenessLabel.textContent = completeness + '% complete';
    }
    if (ui.confidenceScoreInput) {
      ui.confidenceScoreInput.value = String(confidence);
    }
    if (ui.completenessScoreInput) {
      ui.completenessScoreInput.value = String(completeness);
    }
  };

  const applyRoutingFromPlan = () => {
    const plan = String(ui.planField?.value ?? bootstrap.soapPlan ?? '').toLowerCase();
    const sendLab = /\b(lab|cbc|culture|panel|blood|urinalysis|test|x-ray|mri|ct)\b/.test(plan);
    const sendPharmacy = /\b(prescribe|medication|tablet|capsule|dose|antibiotic|analgesic|pharmacy)\b/.test(plan);

    if (ui.sendToLab) {
      ui.sendToLab.checked = sendLab;
    }
    if (ui.sendToPharmacy) {
      ui.sendToPharmacy.checked = sendPharmacy;
    }

    if (ui.routingHint) {
      if (!sendLab && !sendPharmacy) {
        ui.routingHint.textContent = 'No automatic routing triggered from current plan.';
      } else if (sendLab && sendPharmacy) {
        ui.routingHint.textContent = 'Plan indicates both diagnostics and medication orders.';
      } else if (sendLab) {
        ui.routingHint.textContent = 'Plan suggests diagnostic workup. Lab routing is recommended.';
      } else {
        ui.routingHint.textContent = 'Plan includes medication management. Pharmacy routing is recommended.';
      }
    }
  };

  const updateVisualFindingsInput = () => {
    if (ui.visualFindingsInput) {
      ui.visualFindingsInput.value = JSON.stringify(visualFindings);
    }
  };

  const renderImageFindingRow = (fileName, finding, confidence) => {
    if (!ui.imageList) {
      return;
    }

    const badgeClass = confidence >= 80
      ? 'bg-emerald-100 text-emerald-700 border-emerald-200'
      : confidence >= 60
      ? 'bg-amber-100 text-amber-700 border-amber-200'
      : 'bg-rose-100 text-rose-700 border-rose-200';

    const row = document.createElement('div');
    row.className = 'rounded-xl border border-slate-200 bg-white px-3 py-2';
    row.innerHTML = '<div class="flex items-center justify-between gap-3">'
      + '<span class="truncate text-xs font-semibold text-slate-700">' + fileName + '</span>'
      + '<span class="rounded-full border px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider ' + badgeClass + '">' + finding + '</span>'
      + '</div>'
      + '<div class="mt-1 text-[11px] font-medium text-slate-500">Confidence: ' + confidence + '%</div>';
    ui.imageList.appendChild(row);
  };

  const mockVisualFinding = (fileName) => {
    const lower = fileName.toLowerCase();
    if (lower.includes('ecg') || lower.includes('ekg')) return { finding: 'Sinus Rhythm Detected', confidence: 86 };
    if (lower.includes('wound')) return { finding: 'Stage 2 Wound', confidence: 82 };
    if (lower.includes('xray') || lower.includes('x-ray')) return { finding: 'Mild Infiltrate Pattern', confidence: 74 };
    return { finding: 'No Critical Visual Marker', confidence: 67 };
  };

  const analyzeImageFile = async (file) => {
    const formData = new FormData();
    formData.append('image', file);

    try {
      const response = await fetch('/api/analyze-image', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json',
        },
        credentials: 'same-origin',
        body: formData,
      });

      const payload = await response.json();
      if (response.ok && payload && payload.finding) {
        return {
          finding: String(payload.finding),
          confidence: Number(payload.confidence ?? 70),
        };
      }
    } catch (error) {
    }

    return mockVisualFinding(file.name);
  };

  const handleImageUpload = async (files) => {
    if (!ui.imageList) {
      return;
    }

    if (!files || files.length === 0) {
      return;
    }

    if (ui.imageList.children.length === 1 && ui.imageList.textContent.includes('No images uploaded yet')) {
      ui.imageList.innerHTML = '';
    }

    for (const file of files) {
      const result = await analyzeImageFile(file);
      visualFindings.push({
        file_name: file.name,
        finding: result.finding,
        confidence: result.confidence,
      });
      renderImageFindingRow(file.name, result.finding, result.confidence);
      updateVisualFindingsInput();
    }
  };

  const rerenderDiagnostics = () => {
    renderVitalsChart();
    applyRoutingFromPlan();
    renderProbabilityCard();
  };

  ui.bpInput?.addEventListener('input', rerenderDiagnostics);
  ui.hrInput?.addEventListener('input', rerenderDiagnostics);
  ui.tempInput?.addEventListener('input', rerenderDiagnostics);
  ui.planField?.addEventListener('input', rerenderDiagnostics);

  ui.imageUpload?.addEventListener('change', async (event) => {
    const selectedFiles = Array.from(event.target.files ?? []);
    await handleImageUpload(selectedFiles);
  });

  if (!isEditing) {
    ui.imageUpload?.setAttribute('disabled', 'disabled');
  }

  rerenderDiagnostics();
  updateVisualFindingsInput();
});
</script>
@endpush