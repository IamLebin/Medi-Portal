import { useState, useEffect } from 'react';
import { 
  Search, 
  UserPlus, 
  MoreVertical, 
  Mail, 
  Phone, 
  Calendar, 
  ChevronRight,
  Filter,
  Download,
  ArrowUpDown
} from 'lucide-react';

interface Patient {
  id: number;
  name: string;
  dob: string;
  gender: string;
  allergies: string;
  contact: string;
  height: string;
  weight: string;
  created_at: string;
}

export default function Patients({ 
  onSelectPatient 
}: { 
  onSelectPatient: (id: number) => void 
}) {
  const [patients, setPatients] = useState<Patient[]>([]);
  const [loading, setLoading] = useState(true);
  const [searchQuery, setSearchQuery] = useState('');

  useEffect(() => {
    fetch('/api/patients')
      .then(res => res.json())
      .then(data => {
        setPatients(data);
        setLoading(false);
      });
  }, []);

  const filteredPatients = patients.filter(p => 
    p.name.toLowerCase().includes(searchQuery.toLowerCase())
  );

  return (
    <div className="space-y-8">
      {/* Header Section */}
      <div className="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div className="space-y-1">
          <h2 className="text-3xl font-bold text-slate-900 tracking-tight">Patient Directory</h2>
          <p className="text-slate-500 font-medium">Manage and review patient clinical records</p>
        </div>
        <div className="flex items-center gap-3">
          <button className="p-3 bg-white border border-slate-200 rounded-2xl text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
            <Download size={20} />
          </button>
          <button className="bg-indigo-600 text-white px-8 py-3.5 rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 flex items-center gap-2">
            <UserPlus size={20} /> Add New Patient
          </button>
        </div>
      </div>

      {/* Search & Filters */}
      <div className="flex flex-col md:flex-row gap-4">
        <div className="relative flex-1">
          <Search className="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" size={20} />
          <input 
            type="text" 
            placeholder="Search by name, ID, or contact..." 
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

      {/* Patients Table */}
      <div className="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        {loading ? (
          <div className="p-24 flex justify-center">
            <div className="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-600"></div>
          </div>
        ) : filteredPatients.length === 0 ? (
          <div className="p-24 text-center space-y-4">
            <div className="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto">
              <Search className="text-slate-300" size={32} />
            </div>
            <div className="space-y-1">
              <p className="text-slate-900 font-bold text-lg">No patients found</p>
              <p className="text-slate-500">Try adjusting your search or filters</p>
            </div>
          </div>
        ) : (
          <div className="overflow-x-auto">
            <table className="w-full text-left">
              <thead>
                <tr className="text-[10px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-50">
                  <th className="px-10 py-6">PATIENT NAME</th>
                  <th className="px-10 py-6">DOB / GENDER</th>
                  <th className="px-10 py-6">CONTACT</th>
                  <th className="px-10 py-6">VITALS</th>
                  <th className="px-10 py-6">ALLERGIES</th>
                  <th className="px-10 py-6 text-right">ACTIONS</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-50">
                {filteredPatients.map((p) => (
                  <tr 
                    key={p.id} 
                    className="group hover:bg-slate-50/50 transition-colors cursor-pointer"
                    onClick={() => onSelectPatient(p.id)}
                  >
                    <td className="px-10 py-6">
                      <div className="flex items-center gap-4">
                        <div className="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 font-bold group-hover:bg-indigo-600 group-hover:text-white transition-all">
                          {p.name.split(' ').map(n => n[0]).join('')}
                        </div>
                        <div>
                          <div className="font-bold text-slate-900">{p.name}</div>
                          <div className="text-xs text-slate-400 font-bold tracking-wider">ID: #{p.id.toString().padStart(4, '0')}</div>
                        </div>
                      </div>
                    </td>
                    <td className="px-10 py-6">
                      <div className="text-sm font-bold text-slate-700">{p.dob}</div>
                      <div className="text-xs text-slate-400 font-medium">{p.gender}</div>
                    </td>
                    <td className="px-10 py-6">
                      <div className="text-sm font-bold text-slate-700">{p.contact || '—'}</div>
                    </td>
                    <td className="px-10 py-6">
                      <div className="text-sm font-bold text-slate-700">
                        {p.height ? `${p.height}cm` : '—'} / {p.weight ? `${p.weight}kg` : '—'}
                      </div>
                    </td>
                    <td className="px-10 py-6">
                      {p.allergies ? (
                        <span className="px-3 py-1 bg-rose-50 text-rose-600 text-[10px] font-bold uppercase rounded-lg border border-rose-100">
                          {p.allergies}
                        </span>
                      ) : (
                        <span className="text-slate-300 text-xs font-bold">—</span>
                      )}
                    </td>
                    <td className="px-10 py-6 text-right">
                      <button 
                        className="p-2 text-slate-300 hover:text-indigo-600 hover:bg-indigo-50 rounded-xl transition-all"
                        onClick={(e) => {
                          e.stopPropagation();
                          // Handle more actions
                        }}
                      >
                        <MoreVertical size={20} />
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        )}
      </div>
    </div>
  );
}
