import React, { useState, useEffect } from 'react';
import { 
  ArrowLeft, 
  Calendar, 
  Clock, 
  User, 
  FileText, 
  Activity, 
  Clipboard, 
  Download,
  Share2,
  AlertCircle,
  Edit3,
  Save,
  CheckCircle2,
  X,
  Printer
} from 'lucide-react';

interface ConsultationDetailData {
  id: number;
  patient_name: string;
  patient_dob: string;
  patient_gender: string;
  patient_allergies: string;
  patient_contact: string;
  patient_height: string;
  patient_weight: string;
  status: string;
  date: string;
  time: string;
  duration: string;
  chief_complaint: string;
  transcript: string;
  symptoms: string;
  doctor_notes: string;
  soap_subjective: string;
  soap_objective: string;
  soap_assessment: string;
  soap_plan: string;
  blood_pressure: string;
  heart_rate: string;
  temperature: string;
  files: string;
}

export default function ConsultationDetail({ id, onBack }: { id: number, onBack: () => void }) {
  const [data, setData] = useState<ConsultationDetailData | null>(null);
  const [loading, setLoading] = useState(true);
  const [isEditing, setIsEditing] = useState(false);
  const [editData, setEditData] = useState<Partial<ConsultationDetailData>>({});
  const [showConfirmation, setShowConfirmation] = useState(false);
  const [isSaving, setIsSaving] = useState(false);

  useEffect(() => {
    fetch(`/api/consultations/${id}`)
      .then(res => res.json())
      .then(data => {
        setData(data);
        setEditData(data);
        setLoading(false);
      });
  }, [id]);

  const handleSave = async () => {
    setIsSaving(true);
    try {
      const res = await fetch(`/api/consultations/${id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(editData)
      });
      if (res.ok) {
        setData({ ...data!, ...editData });
        setIsEditing(false);
        setShowConfirmation(true);
        setTimeout(() => setShowConfirmation(false), 3000);
      }
    } catch (error) {
      console.error("Error saving consultation:", error);
    } finally {
      setIsSaving(false);
    }
  };

  if (loading) {
    return (
      <div className="flex justify-center items-center h-64">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
      </div>
    );
  }

  if (!data) return <div>Consultation not found.</div>;

  return (
    <div className="space-y-8 pb-20">
      {showConfirmation && (
        <div className="fixed top-24 right-8 bg-emerald-600 text-white px-6 py-4 rounded-2xl shadow-2xl z-50 flex items-center gap-3 animate-in fade-in slide-in-from-right-8">
          <CheckCircle2 size={24} />
          <span className="font-bold">Consultation updated successfully!</span>
        </div>
      )}

      <div className="flex items-center justify-between">
        <button 
          onClick={onBack}
          className="flex items-center gap-2 text-slate-500 hover:text-indigo-600 transition-colors font-bold"
        >
          <ArrowLeft size={20} /> Back to History
        </button>
        <div className="flex gap-3">
          {isEditing ? (
            <>
              <button 
                onClick={() => {
                  setIsEditing(false);
                  setEditData(data);
                }}
                className="px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-2xl font-bold hover:bg-slate-50 transition-all shadow-sm"
              >
                Cancel
              </button>
              <button 
                onClick={handleSave}
                disabled={isSaving}
                className="px-8 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 flex items-center gap-2"
              >
                {isSaving ? <div className="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div> : <Save size={20} />}
                Save Changes
              </button>
            </>
          ) : (
            <>
              <button className="p-3 bg-white border border-slate-200 rounded-2xl text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
                <Share2 size={20} />
              </button>
              <button 
                onClick={() => setIsEditing(true)}
                className="px-8 py-3 bg-white border border-slate-200 text-indigo-600 rounded-2xl font-bold hover:bg-slate-50 transition-all shadow-sm flex items-center gap-2"
              >
                <Edit3 size={20} /> Edit Record
              </button>
              <button className="px-8 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 flex items-center gap-2">
                <Printer size={20} /> Print Summary
              </button>
            </>
          )}
        </div>
      </div>

      {/* Header Info */}
      <div className="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-wrap items-center justify-between gap-8">
        <div className="flex items-center gap-8">
          <div className="w-24 h-24 bg-indigo-600 rounded-[2rem] flex items-center justify-center text-white text-4xl font-bold shadow-xl shadow-indigo-100">
            {data.patient_name.split(' ').map(n => n[0]).join('')}
          </div>
          <div className="space-y-2">
            <h2 className="text-4xl font-bold text-slate-900 tracking-tight">{data.patient_name}</h2>
            <div className="flex flex-wrap items-center gap-x-6 gap-y-2 text-slate-500 font-bold text-sm">
              <span className="flex items-center gap-2"><User size={18} className="text-slate-400" /> {data.patient_gender}, {data.patient_dob}</span>
              <span className="flex items-center gap-2 text-indigo-600 font-bold tracking-wide">{data.patient_contact}</span>
              <span className="flex items-center gap-2">
                {data.patient_height && `${data.patient_height}cm`}
                {data.patient_height && data.patient_weight && ' / '}
                {data.patient_weight && `${data.patient_weight}kg`}
              </span>
              {isEditing ? (
                <select 
                  className="bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold outline-none focus:ring-2 focus:ring-indigo-500"
                  value={editData.status}
                  onChange={(e) => setEditData({...editData, status: e.target.value})}
                >
                  <option>Completed</option>
                  <option>Follow-up Required</option>
                  <option>Pending Results</option>
                </select>
              ) : (
                <span className={`px-4 py-1.5 rounded-xl text-[10px] font-bold uppercase tracking-widest ${
                  data.status === 'Completed' ? 'bg-emerald-50 text-emerald-600' : 'bg-indigo-50 text-indigo-600'
                }`}>
                  {data.status}
                </span>
              )}
            </div>
          </div>
        </div>

        <div className="flex gap-12">
          {isEditing ? (
            <>
              <div className="space-y-2">
                <div className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Date</div>
                <input 
                  type="date" 
                  className="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm font-bold outline-none focus:ring-2 focus:ring-indigo-500"
                  value={editData.date}
                  onChange={(e) => setEditData({...editData, date: e.target.value})}
                />
              </div>
              <div className="space-y-2">
                <div className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Time</div>
                <input 
                  type="text" 
                  className="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-sm font-bold outline-none focus:ring-2 focus:ring-indigo-500"
                  value={editData.time}
                  onChange={(e) => setEditData({...editData, time: e.target.value})}
                />
              </div>
            </>
          ) : (
            <>
              <InfoStat icon={<Calendar className="text-indigo-600" />} label="Date" value={data.date} />
              <InfoStat icon={<Clock className="text-indigo-600" />} label="Time" value={data.time} />
              <InfoStat icon={<Activity className="text-indigo-600" />} label="Duration" value={data.duration} />
            </>
          )}
        </div>
      </div>

      {data.patient_allergies && (
        <div className="bg-rose-50 border border-rose-100 p-8 rounded-[2rem] flex items-center gap-6">
          <div className="w-14 h-14 bg-rose-100 rounded-2xl flex items-center justify-center text-rose-600">
            <AlertCircle size={28} />
          </div>
          <div className="space-y-1">
            <div className="text-rose-900 font-bold text-xl">Known Allergies</div>
            <div className="text-rose-600 font-bold uppercase tracking-wider text-sm">{data.patient_allergies}</div>
          </div>
        </div>
      )}

      <div className="grid lg:grid-cols-3 gap-8">
        {/* Main Content */}
        <div className="lg:col-span-2 space-y-8">
          {/* Chief Complaint & Vitals */}
          <div className="grid md:grid-cols-2 gap-8">
            <Section title="Chief Complaint" icon={<Clipboard size={20} />}>
              {isEditing ? (
                <input 
                  type="text" 
                  className="w-full p-5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-indigo-500 font-bold text-slate-900"
                  value={editData.chief_complaint}
                  onChange={(e) => setEditData({...editData, chief_complaint: e.target.value})}
                />
              ) : (
                <div className="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm font-bold text-slate-900 text-lg">
                  {data.chief_complaint || 'No chief complaint recorded.'}
                </div>
              )}
            </Section>
            <Section title="Vitals" icon={<Activity size={20} />}>
              <div className="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-sm grid grid-cols-3 gap-6">
                <div className="text-center space-y-1">
                  <div className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">BP</div>
                  {isEditing ? (
                    <input 
                      type="text" 
                      className="w-full p-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-center outline-none focus:ring-2 focus:ring-indigo-500 font-bold"
                      value={editData.blood_pressure}
                      onChange={(e) => setEditData({...editData, blood_pressure: e.target.value})}
                    />
                  ) : (
                    <div className="font-bold text-slate-900 text-lg">{data.blood_pressure || '—'}</div>
                  )}
                </div>
                <div className="text-center space-y-1">
                  <div className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">HR</div>
                  {isEditing ? (
                    <input 
                      type="text" 
                      className="w-full p-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-center outline-none focus:ring-2 focus:ring-indigo-500 font-bold"
                      value={editData.heart_rate}
                      onChange={(e) => setEditData({...editData, heart_rate: e.target.value})}
                    />
                  ) : (
                    <div className="font-bold text-slate-900 text-lg">{data.heart_rate || '—'}</div>
                  )}
                </div>
                <div className="text-center space-y-1">
                  <div className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Temp</div>
                  {isEditing ? (
                    <input 
                      type="text" 
                      className="w-full p-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-center outline-none focus:ring-2 focus:ring-indigo-500 font-bold"
                      value={editData.temperature}
                      onChange={(e) => setEditData({...editData, temperature: e.target.value})}
                    />
                  ) : (
                    <div className="font-bold text-slate-900 text-lg">{data.temperature || '—'}</div>
                  )}
                </div>
              </div>
            </Section>
          </div>

          {/* SOAP Notes Section */}
          <Section title="Structured SOAP Notes" icon={<Clipboard size={20} />}>
            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
              <SoapBox 
                label="Subjective" 
                value={isEditing ? editData.soap_subjective || '' : data.soap_subjective || ''} 
                isEditing={isEditing}
                onChange={(val) => setEditData({...editData, soap_subjective: val})}
              />
              <SoapBox 
                label="Objective" 
                value={isEditing ? editData.soap_objective || '' : data.soap_objective || ''} 
                isEditing={isEditing}
                onChange={(val) => setEditData({...editData, soap_objective: val})}
              />
              <SoapBox 
                label="Assessment" 
                value={isEditing ? editData.soap_assessment || '' : data.soap_assessment || ''} 
                isEditing={isEditing}
                onChange={(val) => setEditData({...editData, soap_assessment: val})}
              />
              <SoapBox 
                label="Plan" 
                value={isEditing ? editData.soap_plan || '' : data.soap_plan || ''} 
                isEditing={isEditing}
                onChange={(val) => setEditData({...editData, soap_plan: val})}
              />
            </div>
          </Section>

          <Section title="Doctor Notes" icon={<FileText size={20} />}>
            {isEditing ? (
              <textarea 
                className="w-full p-8 bg-slate-50 border border-slate-200 rounded-[2rem] outline-none focus:ring-2 focus:ring-indigo-500 min-h-[250px] font-medium text-slate-700 leading-relaxed"
                value={editData.doctor_notes}
                onChange={(e) => setEditData({...editData, doctor_notes: e.target.value})}
              />
            ) : (
              <div className="bg-white p-10 rounded-[2rem] text-slate-700 leading-relaxed whitespace-pre-wrap border border-slate-100 shadow-sm font-medium">
                {data.doctor_notes || 'No clinical notes recorded.'}
              </div>
            )}
          </Section>

          <Section title="Consultation Transcript" icon={<Clipboard size={20} />}>
            {isEditing ? (
              <textarea 
                className="w-full p-8 bg-slate-50 border border-slate-200 rounded-[2rem] outline-none focus:ring-2 focus:ring-indigo-500 min-h-[250px] italic font-medium text-slate-600 leading-relaxed"
                value={editData.transcript}
                onChange={(e) => setEditData({...editData, transcript: e.target.value})}
              />
            ) : (
              <div className="bg-slate-50 p-10 rounded-[2rem] text-slate-600 leading-relaxed whitespace-pre-wrap border border-slate-100 italic font-medium">
                "{data.transcript || 'No transcript available for this consultation.'}"
              </div>
            )}
          </Section>
        </div>

        {/* Sidebar Content */}
        <div className="space-y-8">
          <Section title="Identified Symptoms" icon={<Activity size={20} />}>
            {isEditing ? (
              <textarea 
                className="w-full p-6 bg-slate-50 border border-slate-200 rounded-[2rem] outline-none focus:ring-2 focus:ring-indigo-500 min-h-[150px] font-bold text-indigo-900"
                value={editData.symptoms}
                onChange={(e) => setEditData({...editData, symptoms: e.target.value})}
              />
            ) : (
              <div className="bg-indigo-50/50 p-8 rounded-[2rem] border border-indigo-100">
                <div className="space-y-4">
                  {data.symptoms ? data.symptoms.split(',').map((s, i) => (
                    <div key={i} className="flex items-center gap-3 text-indigo-900 font-bold">
                      <div className="w-2.5 h-2.5 bg-indigo-600 rounded-full shadow-sm shadow-indigo-200"></div>
                      {s.trim()}
                    </div>
                  )) : <p className="text-indigo-400 text-sm italic font-bold">No symptoms identified.</p>}
                </div>
              </div>
            )}
          </Section>

          <Section title="Attachments" icon={<Download size={20} />}>
            <div className="space-y-4">
              <div className="p-5 bg-white border border-slate-100 rounded-[1.5rem] flex items-center justify-between group cursor-pointer hover:border-indigo-400 transition-all shadow-sm">
                <div className="flex items-center gap-4">
                  <div className="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-400 group-hover:text-indigo-600 group-hover:bg-indigo-50 transition-all">
                    <FileText size={24} />
                  </div>
                  <div>
                    <div className="text-sm font-bold text-slate-900">Lab_Results.pdf</div>
                    <div className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">2.4 MB • PDF</div>
                  </div>
                </div>
                <Download size={20} className="text-slate-300 group-hover:text-indigo-600 transition-colors" />
              </div>
            </div>
          </Section>
        </div>
      </div>
    </div>
  );
}

function InfoStat({ icon, label, value }: { icon: React.ReactNode, label: string, value: string }) {
  return (
    <div className="flex items-center gap-4">
      <div className="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center shadow-sm">
        {icon}
      </div>
      <div>
        <div className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{label}</div>
        <div className="font-bold text-slate-900">{value}</div>
      </div>
    </div>
  );
}

function Section({ title, icon, children }: { title: string, icon: React.ReactNode, children: React.ReactNode }) {
  return (
    <div className="space-y-5">
      <h3 className="text-xl font-bold text-slate-900 flex items-center gap-3 tracking-tight">
        <span className="text-indigo-600">{icon}</span>
        {title}
      </h3>
      {children}
    </div>
  );
}

function SoapBox({ label, value, isEditing, onChange }: { label: string, value: string, isEditing: boolean, onChange: (val: string) => void }) {
  return (
    <div className="bg-slate-50/50 p-8 rounded-[2rem] border border-slate-100">
      <div className="text-[10px] font-bold text-indigo-600 uppercase tracking-widest mb-3">{label}</div>
      {isEditing ? (
        <textarea 
          className="w-full bg-transparent border-none outline-none text-slate-700 text-sm font-medium leading-relaxed resize-none focus:ring-0 p-0"
          value={value}
          onChange={(e) => onChange(e.target.value)}
          rows={5}
        />
      ) : (
        <div className="text-slate-700 text-sm font-medium leading-relaxed whitespace-pre-wrap">
          {value || `No ${label.toLowerCase()} notes.`}
        </div>
      )}
    </div>
  );
}
