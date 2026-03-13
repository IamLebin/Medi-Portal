import React, { useState, useEffect } from 'react';
import { 
  ArrowLeft, 
  Download, 
  Calendar, 
  Clock, 
  Activity, 
  Weight as WeightIcon, 
  Droplets,
  ChevronRight,
  FileText,
  AlertCircle
} from 'lucide-react';

interface PatientProfileProps {
  id: number;
  onBack: () => void;
}

export default function PatientProfile({ id, onBack }: PatientProfileProps) {
  const [patient, setPatient] = useState<any>(null);
  const [consultations, setConsultations] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const fetchData = async () => {
      try {
        const [pRes, cRes] = await Promise.all([
          fetch(`/api/patients`),
          fetch(`/api/consultations`)
        ]);
        const patients = await pRes.json();
        const allConsultations = await cRes.json();
        
        const foundPatient = patients.find((p: any) => p.id === id);
        const patientConsultations = allConsultations.filter((c: any) => c.patient_id === id);
        
        setPatient(foundPatient);
        setConsultations(patientConsultations);
      } catch (error) {
        console.error('Error fetching patient profile:', error);
      } finally {
        setLoading(false);
      }
    };
    fetchData();
  }, [id]);

  if (loading) return <div className="flex items-center justify-center h-64"><div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div></div>;
  if (!patient) return <div className="text-center p-12 bg-white rounded-3xl border border-slate-100 shadow-sm">Patient not found</div>;

  return (
    <div className="space-y-8">
      <div className="flex items-center gap-4">
        <button 
          onClick={onBack}
          className="p-2 hover:bg-white rounded-xl text-slate-500 transition-all border border-transparent hover:border-slate-200 hover:shadow-sm"
        >
          <ArrowLeft size={20} />
        </button>
        <div className="flex items-center gap-2 text-sm text-slate-500">
          <span>Portal</span>
          <ChevronRight size={14} />
          <span className="font-medium text-slate-900">Patients</span>
        </div>
      </div>

      {/* Patient Header Card */}
      <div className="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm flex flex-col lg:flex-row gap-10 items-start lg:items-center">
        <div className="relative group">
          <div className="w-40 h-40 rounded-[2.5rem] bg-indigo-100 overflow-hidden border-4 border-white shadow-2xl transition-transform group-hover:scale-[1.02]">
            <img 
              src={`https://api.dicebear.com/7.x/avataaars/svg?seed=${patient.name}`} 
              alt={patient.name} 
              className="w-full h-full object-cover" 
            />
          </div>
          <div className="absolute -bottom-2 -right-2 w-10 h-10 bg-emerald-500 border-4 border-white rounded-2xl shadow-lg flex items-center justify-center">
            <div className="w-2 h-2 bg-white rounded-full animate-pulse"></div>
          </div>
        </div>
        
        <div className="flex-1 space-y-6">
          <div className="space-y-2">
            <div className="flex items-center gap-3">
              <h2 className="text-4xl font-bold text-slate-900 tracking-tight">{patient.name}</h2>
              <span className="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[10px] font-bold uppercase tracking-widest border border-indigo-100">Patient</span>
            </div>
            <p className="text-slate-500 font-bold text-sm tracking-widest uppercase">ID: #PX-{1000 + patient.id} • {patient.gender}</p>
          </div>
          <div className="flex flex-wrap gap-3">
            <span className="px-4 py-1.5 bg-emerald-50 text-emerald-700 rounded-xl text-xs font-bold border border-emerald-100">Stable Condition</span>
            <span className="px-4 py-1.5 bg-indigo-50 text-indigo-700 rounded-xl text-xs font-bold border border-indigo-100">{new Date().getFullYear() - new Date(patient.dob).getFullYear()} Years Old</span>
            <span className="px-4 py-1.5 bg-slate-50 text-slate-600 rounded-xl text-xs font-bold border border-slate-100">Last Visit: 2 Days Ago</span>
          </div>
        </div>

        <div className="grid grid-cols-2 gap-x-12 gap-y-8 flex-1 lg:border-l lg:border-slate-100 lg:pl-10">
          <InfoItem label="BLOOD TYPE" value="A+" />
          <InfoItem label="HEIGHT" value={patient.height || "178 cm"} />
          <InfoItem label="WEIGHT" value={patient.weight || "72.4 kg"} />
          <InfoItem label="BMI" value="22.8 (Normal)" />
          <div className="col-span-full space-y-3">
            <p className="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">KNOWN ALLERGIES</p>
            <div className="flex flex-wrap gap-2">
              {patient.allergies?.split(',').map((allergy: string, i: number) => (
                <span key={i} className="px-4 py-1.5 bg-rose-50 text-rose-600 rounded-xl text-xs font-bold flex items-center gap-2 border border-rose-100 shadow-sm shadow-rose-50">
                  <AlertCircle size={14} /> {allergy.trim()}
                </span>
              )) || <span className="text-slate-400 text-xs italic font-medium">No allergies recorded</span>}
            </div>
          </div>
        </div>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {/* Vitals History */}
        <div className="lg:col-span-2 space-y-8">
          <div className="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm space-y-10">
            <div className="flex items-center justify-between">
              <div className="space-y-1">
                <h3 className="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-3">
                  <Activity className="text-indigo-600" /> Vitals History
                </h3>
                <p className="text-slate-500 text-sm font-medium">Health metrics over the last 6 months</p>
              </div>
              <button className="flex items-center gap-2 px-6 py-2.5 bg-indigo-50 text-indigo-600 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-indigo-100 transition-all border border-indigo-100">
                <Download size={16} /> Export Data
              </button>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
              <VitalChartCard 
                label="BLOOD PRESSURE" 
                value={patient.height || "118/76"} 
                unit="mmHg" 
                status="Normal" 
                statusColor="bg-emerald-50 text-emerald-700 border-emerald-100"
                data={[20, 40, 35, 45, 60, 55]}
              />
              <VitalChartCard 
                label="HEART RATE" 
                value="72" 
                unit="bpm" 
                status="Stable" 
                statusColor="bg-indigo-50 text-indigo-700 border-indigo-100"
                data={[40, 45, 42, 48, 44, 46]}
              />
            </div>

            <div className="overflow-hidden rounded-3xl border border-slate-100">
              <table className="w-full text-left">
                <thead>
                  <tr className="bg-slate-50 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                    <th className="px-6 py-4">DATE</th>
                    <th className="px-6 py-4">BP (MMHG)</th>
                    <th className="px-6 py-4">WEIGHT (KG)</th>
                    <th className="px-6 py-4">PULSE (BPM)</th>
                    <th className="px-6 py-4">TEMP (°C)</th>
                  </tr>
                </thead>
                <tbody className="text-sm font-bold text-slate-700">
                  {consultations.slice(0, 5).map((c, i) => (
                    <tr key={i} className="border-b border-slate-50 last:border-none hover:bg-slate-50/50 transition-colors">
                      <td className="px-6 py-5 font-bold text-slate-900">{new Date(c.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}</td>
                      <td className="px-6 py-5">{c.blood_pressure || '118/76'}</td>
                      <td className="px-6 py-5">{patient.weight || '68.4'}</td>
                      <td className="px-6 py-5">{c.heart_rate || '72'}</td>
                      <td className="px-6 py-5">{c.temperature || '36.7'}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        </div>

        {/* Consultations Timeline */}
        <div className="lg:col-span-1 bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm space-y-10">
          <div className="flex items-center justify-between">
            <div className="space-y-1">
              <h3 className="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-3">
                <Clock className="text-indigo-600" /> Timeline
              </h3>
              <p className="text-slate-500 text-sm font-medium">{consultations.length} total visits</p>
            </div>
            <span className="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[10px] font-bold uppercase tracking-widest">History</span>
          </div>

          <div className="relative space-y-10 before:absolute before:left-[9px] before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-100">
            {consultations.map((c, i) => (
              <div key={i} className="relative pl-10 space-y-4 group">
                <div className={`absolute left-0 top-1.5 w-5 h-5 rounded-full border-4 border-white shadow-md transition-transform group-hover:scale-110 ${i === 0 ? 'bg-indigo-600' : 'bg-slate-300'}`}></div>
                <div className="space-y-1">
                  <p className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                    {new Date(c.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })} • {c.type || 'FOLLOW-UP'}
                  </p>
                  <h4 className="text-lg font-bold text-indigo-900 tracking-tight group-hover:text-indigo-600 transition-colors">{c.chief_complaint || 'General Checkup'}</h4>
                </div>
                <div className="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                  <p className="text-xs text-slate-600 leading-relaxed font-medium line-clamp-3">
                    "{c.doctor_notes || 'Patient reports slight dizziness in mornings. Continuing current dosage and monitoring blood pressure daily.'}"
                  </p>
                </div>
                <button className="flex items-center gap-2 px-6 py-2 bg-white text-indigo-600 rounded-xl font-bold text-[10px] uppercase tracking-widest hover:bg-indigo-50 transition-all border border-slate-100 shadow-sm">
                  View Full SOAP <ChevronRight size={14} />
                </button>
              </div>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}

function InfoItem({ label, value }: { label: string, value: string }) {
  return (
    <div className="space-y-1">
      <p className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{label}</p>
      <p className="text-sm font-bold text-slate-900">{value}</p>
    </div>
  );
}

function VitalChartCard({ label, value, unit, status, statusColor, data }: { 
  label: string, value: string, unit: string, status: string, statusColor: string, data: number[] 
}) {
  return (
    <div className="p-6 bg-slate-50 rounded-3xl border border-slate-100 space-y-6">
      <div className="flex items-center justify-between">
        <div className="space-y-1">
          <p className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{label}</p>
          <div className="flex items-baseline gap-1">
            <span className="text-2xl font-bold text-slate-900">{value}</span>
            <span className="text-xs text-slate-500">{unit}</span>
          </div>
        </div>
        <span className={`px-2 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider ${statusColor}`}>{status}</span>
      </div>
      <div className="flex items-end gap-1 h-12">
        {data.map((h, i) => (
          <div 
            key={i} 
            className={`flex-1 rounded-sm transition-all duration-500 ${i === data.length - 1 ? 'bg-indigo-600' : 'bg-indigo-200'}`} 
            style={{ height: `${h}%` }}
          ></div>
        ))}
      </div>
      <div className="flex justify-between text-[8px] font-bold text-slate-400 uppercase tracking-widest">
        <span>Oct 12</span>
        <span>Today</span>
      </div>
    </div>
  );
}
