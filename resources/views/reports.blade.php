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
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                </svg>
                AI INSIGHTS
            </button>
            <button class="flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-50 transition-all">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Date Range
            </button>
            <button class="flex items-center gap-2 px-8 py-2.5 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100">
                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Export
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm space-y-6 hover:shadow-md transition-all group">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">TOTAL CONSULTATIONS</span>
                <div class="p-2 bg-slate-50 rounded-xl group-hover:bg-indigo-50 transition-colors">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
            </div>
            <div class="space-y-2">
                <p class="text-4xl font-bold text-slate-900 tracking-tight">247</p>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-emerald-600">+12% from last month</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm space-y-6 hover:shadow-md transition-all group">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">AI ACCURACY</span>
                <div class="p-2 bg-slate-50 rounded-xl group-hover:bg-emerald-50 transition-colors">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="space-y-2">
                <p class="text-4xl font-bold text-slate-900 tracking-tight">94.2%</p>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-emerald-600">+2.1% improvement</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm space-y-6 hover:shadow-md transition-all group">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">TIME SAVED</span>
                <div class="p-2 bg-slate-50 rounded-xl group-hover:bg-amber-50 transition-colors">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="space-y-2">
                <p class="text-4xl font-bold text-slate-900 tracking-tight">156h</p>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-emerald-600">Documentation time reduced</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm space-y-6 hover:shadow-md transition-all group">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">PATIENT SATISFACTION</span>
                <div class="p-2 bg-slate-50 rounded-xl group-hover:bg-indigo-50 transition-colors">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                    </svg>
                </div>
            </div>
            <div class="space-y-2">
                <p class="text-4xl font-bold text-slate-900 tracking-tight">4.8/5</p>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-emerald-600">Based on 89 reviews</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-8">
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Consultation Trends</h3>
                    <p class="text-slate-500 text-sm font-medium">Distribution of cases by category</p>
                </div>
                <div class="flex bg-slate-100 p-1 rounded-xl">
                    <button class="px-4 py-1.5 bg-white text-slate-900 rounded-lg text-xs font-bold shadow-sm">Week</button>
                    <button class="px-4 py-1.5 text-slate-500 rounded-lg text-xs font-bold hover:text-slate-700">Month</button>
                    <button class="px-4 py-1.5 text-slate-500 rounded-lg text-xs font-bold hover:text-slate-700">Year</button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-2.5 h-2.5 rounded-full bg-indigo-600"></div>
                                <span class="font-bold text-slate-700 text-sm">Hypertension</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="font-bold text-slate-900 text-sm">42</span>
                                <span class="text-[10px] font-bold text-slate-400">35%</span>
                            </div>
                        </div>
                        <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-indigo-600 rounded-full transition-all duration-1000" style="width: 35%"></div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-2.5 h-2.5 rounded-full bg-emerald-600"></div>
                                <span class="font-bold text-slate-700 text-sm">Diabetes</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="font-bold text-slate-900 text-sm">38</span>
                                <span class="text-[10px] font-bold text-slate-400">28%</span>
                            </div>
                        </div>
                        <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-600 rounded-full transition-all duration-1000" style="width: 28%"></div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-2.5 h-2.5 rounded-full bg-rose-600"></div>
                                <span class="font-bold text-slate-700 text-sm">Cardiac Care</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="font-bold text-slate-900 text-sm">31</span>
                                <span class="text-[10px] font-bold text-slate-400">22%</span>
                            </div>
                        </div>
                        <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-rose-600 rounded-full transition-all duration-1000" style="width: 22%"></div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-2.5 h-2.5 rounded-full bg-amber-500"></div>
                                <span class="font-bold text-slate-700 text-sm">Respiratory</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="font-bold text-slate-900 text-sm">24</span>
                                <span class="text-[10px] font-bold text-slate-400">15%</span>
                            </div>
                        </div>
                        <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-amber-500 rounded-full transition-all duration-1000" style="width: 15%"></div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-center relative">
                    <div class="w-48 h-48 rounded-full border-[16px] border-slate-50 relative flex items-center justify-center">
                        <div class="absolute inset-0 rounded-full border-[16px] border-indigo-600 border-r-transparent border-b-transparent -rotate-45"></div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-slate-900">247</p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1 bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-8">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-slate-900 tracking-tight">AI Performance</h3>
                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                </svg>
            </div>
            <div class="space-y-8">
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-slate-600">SOAP Note Accuracy</span>
                        <span class="text-slate-900">96%</span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-600 rounded-full transition-all duration-1000" style="width: 96%"></div>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-slate-600">Vital Signs Detection</span>
                        <span class="text-slate-900">89%</span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-600 rounded-full transition-all duration-1000" style="width: 89%"></div>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-slate-600">Medication Suggestions</span>
                        <span class="text-slate-900">92%</span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-rose-500 rounded-full transition-all duration-1000" style="width: 92%"></div>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-slate-600">Diagnosis Accuracy</span>
                        <span class="text-slate-900">87%</span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-900 rounded-full transition-all duration-1000" style="width: 87%"></div>
                    </div>
                </div>
            </div>
            <div class="pt-6 border-t border-slate-100">
                <div class="bg-indigo-50 p-6 rounded-3xl space-y-3">
                    <p class="text-xs font-bold text-indigo-900 uppercase tracking-widest">AI Insight</p>
                    <p class="text-sm text-indigo-700 leading-relaxed font-medium">
                        "Your documentation speed has increased by 24% this week. AI accuracy remains high at 96%."
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection