import React from 'react';
import { 
  BarChart3, 
  TrendingUp, 
  Target, 
  Clock, 
  Star, 
  Download, 
  Calendar,
  Sparkles
} from 'lucide-react';

export default function Reports() {
  return (
    <div className="space-y-8">
      <div className="flex items-center justify-between">
        <div className="space-y-1">
          <h2 className="text-3xl font-bold text-slate-900 tracking-tight">Reports & Analytics</h2>
          <p className="text-slate-500 font-medium">Clinical performance metrics and AI-generated insights</p>
        </div>
        <div className="flex items-center gap-3">
          <button className="flex items-center gap-2 px-5 py-2.5 bg-indigo-50 text-indigo-700 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-all border border-indigo-100">
            <Sparkles size={18} /> AI INSIGHTS
          </button>
          <button className="flex items-center gap-2 px-5 py-2.5 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-50 transition-all">
            <Calendar size={18} /> Date Range
          </button>
          <button className="flex items-center gap-2 px-8 py-2.5 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100">
            <Download size={18} /> Export
          </button>
        </div>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <StatCard 
          title="TOTAL CONSULTATIONS" 
          value="247" 
          change="+12% from last month" 
          trend="up"
          icon={<TrendingUp className="text-indigo-600" size={20} />} 
        />
        <StatCard 
          title="AI ACCURACY" 
          value="94.2%" 
          change="+2.1% improvement" 
          trend="up"
          icon={<Target className="text-emerald-600" size={20} />} 
        />
        <StatCard 
          title="TIME SAVED" 
          value="156h" 
          change="Documentation time reduced" 
          trend="up"
          icon={<Clock className="text-amber-600" size={20} />} 
        />
        <StatCard 
          title="PATIENT SATISFACTION" 
          value="4.8/5" 
          change="Based on 89 reviews" 
          trend="up"
          icon={<Star className="text-indigo-600" size={20} />} 
        />
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div className="lg:col-span-2 bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-8">
          <div className="flex items-center justify-between">
            <div className="space-y-1">
              <h3 className="text-2xl font-bold text-slate-900 tracking-tight">Consultation Trends</h3>
              <p className="text-slate-500 text-sm font-medium">Distribution of cases by category</p>
            </div>
            <div className="flex bg-slate-100 p-1 rounded-xl">
              <button className="px-4 py-1.5 bg-white text-slate-900 rounded-lg text-xs font-bold shadow-sm">Week</button>
              <button className="px-4 py-1.5 text-slate-500 rounded-lg text-xs font-bold hover:text-slate-700">Month</button>
              <button className="px-4 py-1.5 text-slate-500 rounded-lg text-xs font-bold hover:text-slate-700">Year</button>
            </div>
          </div>
          
          <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div className="space-y-4">
              <TrendItem label="Hypertension" value={42} color="bg-indigo-600" percentage={35} />
              <TrendItem label="Diabetes" value={38} color="bg-emerald-600" percentage={28} />
              <TrendItem label="Cardiac Care" value={31} color="bg-rose-600" percentage={22} />
              <TrendItem label="Respiratory" value={24} color="bg-amber-500" percentage={15} />
            </div>
            <div className="flex items-center justify-center relative">
              <div className="w-48 h-48 rounded-full border-[16px] border-slate-50 relative flex items-center justify-center">
                <div className="absolute inset-0 rounded-full border-[16px] border-indigo-600 border-r-transparent border-b-transparent -rotate-45"></div>
                <div className="text-center">
                  <p className="text-3xl font-bold text-slate-900">247</p>
                  <p className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div className="lg:col-span-1 bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-8">
          <div className="flex items-center justify-between">
            <h3 className="text-xl font-bold text-slate-900 tracking-tight">AI Performance</h3>
            <Sparkles className="text-indigo-400" size={20} />
          </div>
          <div className="space-y-8">
            <MetricItem label="SOAP Note Accuracy" value={96} color="bg-indigo-600" />
            <MetricItem label="Vital Signs Detection" value={89} color="bg-emerald-600" />
            <MetricItem label="Medication Suggestions" value={92} color="bg-rose-500" />
            <MetricItem label="Diagnosis Accuracy" value={87} color="bg-indigo-900" />
          </div>
          <div className="pt-6 border-t border-slate-100">
            <div className="bg-indigo-50 p-6 rounded-3xl space-y-3">
              <p className="text-xs font-bold text-indigo-900 uppercase tracking-widest">AI Insight</p>
              <p className="text-sm text-indigo-700 leading-relaxed font-medium">
                "Your documentation speed has increased by 24% this week. AI accuracy remains high at 96%."
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}

function StatCard({ title, value, change, trend, icon }: { title: string, value: string, change: string, trend: 'up' | 'down', icon: React.ReactNode }) {
  return (
    <div className="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm space-y-6 hover:shadow-md transition-all group">
      <div className="flex items-center justify-between">
        <span className="text-[10px] font-bold text-slate-400 tracking-widest uppercase">{title}</span>
        <div className="p-2 bg-slate-50 rounded-xl group-hover:bg-indigo-50 transition-colors">
          {icon}
        </div>
      </div>
      <div className="space-y-2">
        <p className="text-4xl font-bold text-slate-900 tracking-tight">{value}</p>
        <div className="flex items-center gap-2">
          <span className={`text-xs font-bold ${trend === 'up' ? 'text-emerald-600' : 'text-rose-600'}`}>
            {change}
          </span>
        </div>
      </div>
    </div>
  );
}

function TrendItem({ label, value, color, percentage }: { label: string, value: number, color: string, percentage: number }) {
  return (
    <div className="space-y-2">
      <div className="flex items-center justify-between">
        <div className="flex items-center gap-3">
          <div className={`w-2.5 h-2.5 rounded-full ${color}`}></div>
          <span className="font-bold text-slate-700 text-sm">{label}</span>
        </div>
        <div className="flex items-center gap-3">
          <span className="font-bold text-slate-900 text-sm">{value}</span>
          <span className="text-[10px] font-bold text-slate-400">{percentage}%</span>
        </div>
      </div>
      <div className="h-2 bg-slate-100 rounded-full overflow-hidden">
        <div 
          className={`h-full ${color} rounded-full transition-all duration-1000`} 
          style={{ width: `${percentage}%` }}
        ></div>
      </div>
    </div>
  );
}

function MetricItem({ label, value, color }: { label: string, value: number, color: string }) {
  return (
    <div className="space-y-2">
      <div className="flex items-center justify-between text-xs font-bold">
        <span className="text-slate-600">{label}</span>
        <span className="text-slate-900">{value}%</span>
      </div>
      <div className="h-2 bg-slate-100 rounded-full overflow-hidden">
        <div 
          className={`h-full ${color} rounded-full transition-all duration-1000`} 
          style={{ width: `${value}%` }}
        ></div>
      </div>
    </div>
  );
}
