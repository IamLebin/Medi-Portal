import React, { useState, useEffect } from 'react';
import { 
  Search, 
  Calendar, 
  Clock, 
  ChevronRight, 
  Filter,
  FileText,
  User,
  Download,
  ArrowUpDown,
  MoreVertical,
  Plus
} from 'lucide-react';

interface Consultation {
  id: number;
  patient_name: string;
  status: string;
  date: string;
  time: string;
  duration: string;
}

export default function Consultations({ 
  onSelectConsultation,
  onNewConsultation
}: { 
  onSelectConsultation: (id: number) => void,
  onNewConsultation: () => void
}) {
  const [consultations, setConsultations] = useState<Consultation[]>([]);
  const [loading, setLoading] = useState(true);
  const [searchQuery, setSearchQuery] = useState('');

  useEffect(() => {
    fetch('/api/consultations')
      .then(res => res.json())
      .then(data => {
        setConsultations(data);
        setLoading(false);
      });
  }, []);

  const filteredConsultations = consultations.filter(c => 
    c.patient_name.toLowerCase().includes(searchQuery.toLowerCase()) ||
    c.date.includes(searchQuery)
  );

  return (
    <div className="space-y-8">
      {/* Header Section */}
      <div className="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div className="space-y-1">
          <h2 className="text-3xl font-bold text-slate-900 tracking-tight">Consultation History</h2>
          <p className="text-slate-500 font-medium">Review past clinical sessions and AI-generated notes</p>
        </div>
        <div className="flex items-center gap-3">
          <button className="p-3 bg-white border border-slate-200 rounded-2xl text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
            <Download size={20} />
          </button>
          <button 
            onClick={onNewConsultation}
            className="bg-indigo-600 text-white px-8 py-3.5 rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 flex items-center gap-2"
          >
            <Plus size={20} /> New Consultation
          </button>
        </div>
      </div>

      {/* Search & Filters */}
      <div className="flex flex-col md:flex-row gap-4">
        <div className="relative flex-1">
          <Search className="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" size={20} />
          <input 
            type="text" 
            placeholder="Search by patient name, date, or clinical ID..." 
            className="w-full pl-12 pr-4 py-4 bg-white border border-slate-200 rounded-[1.5rem] text-sm focus:ring-2 focus:ring-indigo-500 outline-none shadow-sm"
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
          />
        </div>
        <button className="flex items-center gap-2 px-6 py-4 bg-white border border-slate-200 rounded-[1.5rem] text-slate-600 font-bold text-sm hover:bg-slate-50 transition-all shadow-sm">
          <Filter size={18} /> Filters
        </button>
        <button className="flex items-center gap-2 px-6 py-4 bg-white border border-slate-200 rounded-[1.5rem] text-slate-600 font-bold text-sm hover:bg-slate-50 transition-all shadow-sm">
          <ArrowUpDown size={18} /> Sort
        </button>
      </div>

      {/* Consultations List */}
      <div className="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        {loading ? (
          <div className="p-24 flex justify-center">
            <div className="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-600"></div>
          </div>
        ) : filteredConsultations.length === 0 ? (
          <div className="p-24 text-center space-y-4">
            <div className="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto">
              <FileText className="text-slate-300" size={32} />
            </div>
            <div className="space-y-1">
              <p className="text-slate-900 font-bold text-lg">No records found</p>
              <p className="text-slate-500">Start a new consultation to begin tracking</p>
            </div>
          </div>
        ) : (
          <div className="divide-y divide-slate-50">
            {filteredConsultations.map((c) => (
              <div 
                key={c.id}
                className="w-full flex items-center justify-between p-8 hover:bg-slate-50/50 transition-colors group cursor-pointer"
                onClick={() => onSelectConsultation(c.id)}
              >
                <div className="flex items-center gap-8">
                  <div className="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 font-bold text-lg group-hover:bg-indigo-600 group-hover:text-white transition-all">
                    {c.patient_name.split(' ').map(n => n[0]).join('')}
                  </div>
                  <div>
                    <h3 className="text-lg font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">{c.patient_name}</h3>
                    <div className="flex items-center gap-6 text-sm text-slate-500 mt-2 font-medium">
                      <span className="flex items-center gap-2"><Calendar size={16} className="text-slate-400" /> {c.date}</span>
                      <span className="flex items-center gap-2"><Clock size={16} className="text-slate-400" /> {c.time}</span>
                      <span className="flex items-center gap-2"><FileText size={16} className="text-slate-400" /> {c.duration}</span>
                    </div>
                  </div>
                </div>
                <div className="flex items-center gap-8">
                  <span className={`px-4 py-1.5 rounded-xl text-[10px] font-bold uppercase tracking-widest ${
                    c.status === 'Completed' ? 'bg-emerald-50 text-emerald-600' : 'bg-indigo-50 text-indigo-600'
                  }`}>
                    {c.status}
                  </span>
                  <div className="flex items-center gap-2">
                    <button 
                      className="p-2 text-slate-300 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all"
                      onClick={(e) => {
                        e.stopPropagation();
                        // Handle more actions
                      }}
                    >
                      <MoreVertical size={20} />
                    </button>
                    <ChevronRight className="text-slate-300 group-hover:text-indigo-600 group-hover:translate-x-1 transition-all" size={24} />
                  </div>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  );
}
