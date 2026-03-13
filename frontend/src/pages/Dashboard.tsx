import React, { useState, useEffect } from 'react';
import { 
  Calendar, 
  Clock, 
  User, 
  ChevronRight, 
  Plus, 
  TrendingUp, 
  Users, 
  FileText,
  Search,
  PlusCircle,
  Zap,
  CheckCircle2,
  AlertCircle,
  Sparkles
} from 'lucide-react';

interface Consultation {
  id: number;
  patient_name: string;
  status: string;
  date: string;
  time: string;
  duration: string;
}

export default function Dashboard({ 
  onSelectConsultation, 
  onNewConsultation 
}: { 
  onSelectConsultation: (id: number) => void,
  onNewConsultation: () => void
}) {
  const [consultations, setConsultations] = useState<Consultation[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetch('/api/consultations')
      .then(res => res.json())
      .then(data => {
        setConsultations(data);
        setLoading(false);
      });
  }, []);

  return (
    <div className="space-y-8">
      {/* Hero Banner & Summary */}
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div className="lg:col-span-2 bg-gradient-to-br from-indigo-600 to-indigo-800 p-10 rounded-[2.5rem] text-white shadow-xl shadow-indigo-100 flex flex-col justify-between min-h-[320px]">
          <div className="space-y-2">
            <h2 className="text-4xl font-bold tracking-tight">Good Morning, Dr. Smith</h2>
            <p className="text-indigo-100 text-lg">Clinical overview and patient updates for October 24, 2023</p>
          </div>
          <button 
            onClick={onNewConsultation}
            className="flex items-center gap-3 bg-white text-indigo-900 px-8 py-4 rounded-2xl font-bold text-lg hover:bg-indigo-50 transition-all w-fit shadow-lg shadow-indigo-900/20"
          >
            <PlusCircle size={24} /> Start New Consultation
          </button>
        </div>

        <div className="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-col justify-between">
          <div className="flex items-center justify-between">
            <h3 className="text-slate-500 font-bold text-sm tracking-wide">Today's Summary</h3>
            <TrendingUp className="text-emerald-500" size={20} />
          </div>
          <div className="space-y-1">
            <p className="text-6xl font-bold text-slate-900">12</p>
            <p className="text-slate-500 font-medium">Consultations completed</p>
          </div>
          <div className="space-y-3">
            <div className="flex items-center justify-between text-xs font-bold">
              <span className="text-slate-400 uppercase tracking-widest">Daily Goal: 15</span>
              <span className="text-emerald-600">80%</span>
            </div>
            <div className="h-2 bg-slate-100 rounded-full overflow-hidden">
              <div className="h-full bg-emerald-500 rounded-full w-[80%]"></div>
            </div>
          </div>
        </div>
      </div>

      <div className="grid lg:grid-cols-3 gap-8">
        {/* Left Column: Quick Start & Insights */}
        <div className="space-y-8">
          <div className="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
            <h3 className="text-xl font-bold text-slate-900 flex items-center gap-3">
              <Sparkles className="text-indigo-600" size={20} /> Quick Start Guide
            </h3>
            <div className="space-y-6">
              <GuideItem 
                number="1" 
                title="Verify Patient ID" 
                desc="Scan QR or enter medical record number to begin" 
              />
              <GuideItem 
                number="2" 
                title="Sync Vitals Data" 
                desc="Connect biometric sensors for real-time tracking" 
              />
              <GuideItem 
                number="3" 
                title="Draft Clinical Notes" 
                desc="Review AI-assisted transcription and finalize" 
              />
            </div>
          </div>

          <div className="bg-indigo-50/50 p-8 rounded-[2.5rem] border border-indigo-100 space-y-4">
            <h4 className="text-[10px] font-bold text-indigo-600 uppercase tracking-widest">Critical Insight</h4>
            <p className="text-indigo-900 font-medium leading-relaxed">
              Shift handover reported 3 patients in the Oncology wing showing elevated temperatures. Reviewing...
            </p>
          </div>
        </div>

        {/* Right Column: Patient Queue */}
        <div className="lg:col-span-2 bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
          <div className="flex items-center justify-between">
            <h3 className="text-xl font-bold text-slate-900">Patient Queue</h3>
            <div className="flex bg-slate-100 p-1 rounded-xl">
              <button className="px-4 py-1.5 bg-white text-slate-900 rounded-lg text-xs font-bold shadow-sm">All Status</button>
              <button className="px-4 py-1.5 text-slate-500 rounded-lg text-xs font-bold hover:text-slate-700 transition-colors">Urgent Only</button>
            </div>
          </div>

          <div className="overflow-x-auto">
            <table className="w-full text-left">
              <thead>
                <tr className="text-[10px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100">
                  <th className="pb-4">PATIENT NAME</th>
                  <th className="pb-4">LAST VISIT</th>
                  <th className="pb-4">STATUS</th>
                  <th className="pb-4 text-right">ACTIONS</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-50">
                {loading ? (
                  <tr>
                    <td colSpan={4} className="py-12 text-center">
                      <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600 mx-auto"></div>
                    </td>
                  </tr>
                ) : consultations.length === 0 ? (
                  <tr>
                    <td colSpan={4} className="py-12 text-center text-slate-500">No patients in queue</td>
                  </tr>
                ) : (
                  consultations.slice(0, 5).map((c) => (
                    <tr key={c.id} className="group hover:bg-slate-50/50 transition-colors">
                      <td className="py-4">
                        <div className="flex items-center gap-3">
                          <div className="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-600 font-bold text-sm">
                            {c.patient_name.split(' ').map(n => n[0]).join('')}
                          </div>
                          <span className="font-bold text-slate-900">{c.patient_name}</span>
                        </div>
                      </td>
                      <td className="py-4 text-sm text-slate-500 font-medium">{c.date}</td>
                      <td className="py-4">
                        <span className={`px-3 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider ${
                          c.status === 'Urgent' ? 'bg-rose-50 text-rose-600' : 
                          c.status === 'Ready for Review' ? 'bg-indigo-50 text-indigo-600' :
                          'bg-emerald-50 text-emerald-600'
                        }`}>
                          {c.status || 'Stable'}
                        </span>
                      </td>
                      <td className="py-4 text-right">
                        <button 
                          onClick={() => onSelectConsultation(c.id)}
                          className="text-indigo-600 font-bold text-xs hover:underline"
                        >
                          Review Record
                        </button>
                      </td>
                    </tr>
                  ))
                )}
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  );
}

function GuideItem({ number, title, desc }: { number: string, title: string, desc: string }) {
  return (
    <div className="flex items-start gap-4">
      <div className="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center font-bold text-sm shrink-0">
        {number}
      </div>
      <div className="space-y-1">
        <h4 className="font-bold text-slate-900 text-sm">{title}</h4>
        <p className="text-xs text-slate-500 leading-relaxed">{desc}</p>
      </div>
    </div>
  );
}
