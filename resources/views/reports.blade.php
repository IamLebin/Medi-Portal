@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div class="space-y-1">
            <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Reports & Analytics</h2>
            <p class="text-slate-500 font-medium">Clinical performance metrics and AI-generated insights</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="flex items-center gap-2 px-5 py-2.5 bg-indigo-50 text-indigo-700 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-all border border-indigo-100">
                AI INSIGHTS
            </button>
            <button class="flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-50 transition-all">
                Date Range
            </button>
            <a href="{{ route('reports.export') }}" class="flex items-center gap-2 px-8 py-2.5 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100">
                Export PDF
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm space-y-6 hover:shadow-md transition-all group">
            <span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">TOTAL CONSULTATIONS</span>
            <p class="text-4xl font-bold text-slate-900 tracking-tight">{{ $totalConsultations }}</p>
        </div>

        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm space-y-6 hover:shadow-md transition-all group">
            <span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">COMPLETION RATE</span>
            <p class="text-4xl font-bold text-slate-900 tracking-tight">{{ $completionRate }}%</p>
        </div>
    </div>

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
</div>
@endsection