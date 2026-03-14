import React, { useState, useEffect, useRef } from 'react';
import { 
  Search, 
  Plus, 
  UserPlus, 
  FileText, 
  Mic, 
  Sparkles, 
  CheckCircle, 
  ArrowLeft,
  Upload,
  AlertCircle,
  Users,
  Activity,
  X,
  ChevronRight,
  Clipboard,
  Play,
  Square,
  Download,
  Volume2
} from 'lucide-react';
import { analyzeTranscript, transcribeAudio } from '../services/ai';

interface Patient {
  id: number;
  name: string;
  dob: string;
  gender: string;
  allergies: string;
  contact: string;
  height: string;
  weight: string;
}

export default function NewConsultation({ onComplete, onBack }: { onComplete: () => void, onBack?: () => void }) {
  const [patients, setPatients] = useState<Patient[]>([]);
  const [searchQuery, setSearchQuery] = useState('');
  const [selectedPatient, setSelectedPatient] = useState<Patient | null>(null);
  const [showAddPatient, setShowAddPatient] = useState(false);
  
  // Form State
  const [transcript, setTranscript] = useState('');
  const [chiefComplaint, setChiefComplaint] = useState('');
  const [doctorNotes, setDoctorNotes] = useState('');
  const [symptoms, setSymptoms] = useState('');
  const [vitals, setVitals] = useState({
    blood_pressure: '',
    heart_rate: '',
    temperature: ''
  });
  const [soap, setSoap] = useState({
    subjective: '',
    objective: '',
    assessment: '',
    plan: ''
  });
  const [isAnalyzing, setIsAnalyzing] = useState(false);
  const [isSaving, setIsSaving] = useState(false);

  // Audio Recorder State
  const [isRecording, setIsRecording] = useState(false);
  const [recordingTime, setRecordingTime] = useState(0);
  const [audioBlob, setAudioBlob] = useState<File | Blob | null>(null);
  const [audioUrl, setAudioUrl] = useState<string | null>(null);
  const [recorderStatus, setRecorderStatus] = useState('idle');
  const [transcriptStatus, setTranscriptStatus] = useState('idle');
  const [micPermissionError, setMicPermissionError] = useState<string | null>(null);
  const mediaRecorderRef = useRef<MediaRecorder | null>(null);
  const chunksRef = useRef<Blob[]>([]);
  const timerRef = useRef<NodeJS.Timeout | null>(null);

  useEffect(() => {
    if (isRecording) {
      timerRef.current = setInterval(() => {
        setRecordingTime(prev => prev + 1);
      }, 1000);
    } else {
      if (timerRef.current) clearInterval(timerRef.current);
      setRecordingTime(0);
    }
    return () => {
      if (timerRef.current) clearInterval(timerRef.current);
    };
  }, [isRecording]);

  const formatTime = (seconds: number) => {
    const mins = Math.floor(seconds / 60);
    const secs = seconds % 60;
    return `${mins}:${secs.toString().padStart(2, '0')}`;
  };

  // New Patient State
  const [newPatient, setNewPatient] = useState({
    name: '',
    dob: '',
    gender: 'Male',
    allergies: '',
    contact: '',
    height: '',
    weight: ''
  });

  useEffect(() => {
    fetch('/api/patients')
      .then(res => res.json())
      .then(setPatients);
  }, []);

  const filteredPatients = patients.filter(p => 
    p.name.toLowerCase().includes(searchQuery.toLowerCase())
  );

  const handleAddPatient = async () => {
    const res = await fetch('/api/patients', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(newPatient)
    });
    const data = await res.json();
    const patient = { ...newPatient, id: data.id };
    setPatients([...patients, patient]);
    setSelectedPatient(patient);
    setShowAddPatient(false);
  };

  const handleAnalyze = async () => {
    if (!transcript) return;
    setIsAnalyzing(true);
    const result = await analyzeTranscript(transcript);
    setSymptoms(result.symptoms);
    setChiefComplaint(result.chief_complaint || '');
    setVitals(result.vitals || { blood_pressure: '', heart_rate: '', temperature: '' });
    setDoctorNotes(prev => prev ? `${prev}\n\nAI Summary:\n${result.summary}` : `AI Summary:\n${result.summary}`);
    setSoap(result.soap);
    setIsAnalyzing(false);
  };

  // Audio Recording Logic
  const startRecording = async () => {
    setMicPermissionError(null);
    try {
      if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        throw new Error("Your browser does not support audio recording.");
      }

      const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
      const mediaRecorder = new MediaRecorder(stream);
      mediaRecorderRef.current = mediaRecorder;
      chunksRef.current = [];

      mediaRecorder.ondataavailable = (e) => {
        if (e.data.size > 0) chunksRef.current.push(e.data);
      };

      mediaRecorder.onstop = async () => {
        const blob = new Blob(chunksRef.current, { type: 'audio/webm;codecs=opus' });
        const url = URL.createObjectURL(blob);
        setAudioBlob(blob);
        setAudioUrl(url);
        setRecorderStatus('recording saved');
        
        // Real Transcription
        setTranscriptStatus('generating...');
        try {
          const result = await transcribeAudio(blob);
          setTranscript(result);
          setTranscriptStatus('completed');
        } catch (err) {
          console.error("Transcription error:", err);
          setTranscriptStatus('failed');
        }
      };

      mediaRecorder.start();
      setIsRecording(true);
      setRecorderStatus('recording...');
    } catch (err: any) {
      console.error("Error accessing microphone:", err);
      let message = "Could not access microphone.";
      
      if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
        message = "Microphone permission denied. Please enable it in your browser settings (click the lock icon in the address bar).";
      } else if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
        message = "No microphone found on this device.";
      } else if (err.message) {
        message = err.message;
      }
      
      setMicPermissionError(message);
      setRecorderStatus('error');
    }
  };

  const stopRecording = () => {
    if (mediaRecorderRef.current && isRecording) {
      mediaRecorderRef.current.stop();
      setIsRecording(false);
      mediaRecorderRef.current.stream.getTracks().forEach(track => track.stop());
    }
  };

  const handleAudioUpload = async (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (file) {
      const url = URL.createObjectURL(file);
      setAudioUrl(url);
      setAudioBlob(file);
      setRecorderStatus('file uploaded');
      
      // Real Transcription
      setTranscriptStatus('generating...');
      try {
        const result = await transcribeAudio(file);
        setTranscript(result);
        setTranscriptStatus('completed');
      } catch (err) {
        console.error("Transcription error:", err);
        setTranscriptStatus('failed');
      }
    }
  };

  const downloadRecording = () => {
    if (audioUrl) {
      const a = document.createElement('a');
      a.href = audioUrl;
      a.download = `consultation_recording_${new Date().getTime()}.webm`;
      a.click();
    }
  };

  const clearRecording = () => {
    setAudioBlob(null);
    setAudioUrl(null);
    setRecorderStatus('idle');
    setTranscriptStatus('idle');
    setTranscript('');
  };

  const handleFinish = async () => {
    if (!selectedPatient) return;
    setIsSaving(true);
    
    const now = new Date();
    const consultation = {
      patient_id: selectedPatient.id,
      status: 'Completed',
      date: now.toISOString().split('T')[0],
      time: now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
      duration: '15 mins', // Mock duration
      chief_complaint: chiefComplaint,
      transcript,
      symptoms,
      doctor_notes: doctorNotes,
      soap_subjective: soap.subjective,
      soap_objective: soap.objective,
      soap_assessment: soap.assessment,
      soap_plan: soap.plan,
      blood_pressure: vitals.blood_pressure,
      heart_rate: vitals.heart_rate,
      temperature: vitals.temperature,
      files: ''
    };

    await fetch('/api/consultations', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(consultation)
    });

    setIsSaving(false);
    onComplete();
  };

  return (
    <div className="max-w-4xl mx-auto space-y-8 pb-20">
      <div className="flex items-center justify-between">
        <h2 className="text-2xl font-bold text-slate-800">New Consultation</h2>
      </div>

      {/* Patient Selection */}
      <section className="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
        <div className="flex items-center gap-3 mb-2">
          <div className="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
            <Users size={20} />
          </div>
          <h3 className="text-lg font-bold text-slate-800">Select Patient</h3>
        </div>

        {!selectedPatient ? (
          <div className="space-y-4">
            <div className="relative">
              <Search className="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400" size={20} />
              <input 
                type="text" 
                placeholder="Search by name..." 
                className="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all"
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
              />
            </div>

            {searchQuery && filteredPatients.length > 0 && (
              <div className="border border-slate-100 rounded-2xl overflow-hidden divide-y divide-slate-50">
                {filteredPatients.map(p => (
                  <button 
                    key={p.id}
                    onClick={() => setSelectedPatient(p)}
                    className="w-full p-4 text-left hover:bg-blue-50 transition-colors flex items-center justify-between"
                  >
                    <div>
                      <div className="font-bold text-slate-800">{p.name}</div>
                      <div className="text-sm text-slate-500">DOB: {p.dob} • {p.gender}</div>
                    </div>
                    <ChevronRight size={18} className="text-slate-300" />
                  </button>
                ))}
              </div>
            )}

            <button 
              onClick={() => setShowAddPatient(true)}
              className="w-full p-4 border-2 border-dashed border-slate-200 rounded-2xl text-slate-500 hover:border-blue-400 hover:text-blue-600 transition-all flex items-center justify-center gap-2 font-medium"
            >
              <UserPlus size={20} /> Add New Patient
            </button>
          </div>
        ) : (
          <div className="flex items-center justify-between p-6 bg-blue-50 rounded-2xl border border-blue-100">
            <div className="flex items-center gap-4">
              <div className="w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white font-bold">
                {selectedPatient.name.charAt(0)}
              </div>
              <div>
                <div className="font-bold text-slate-800 text-lg">{selectedPatient.name}</div>
                <div className="text-sm text-blue-600 font-medium">DOB: {selectedPatient.dob} • {selectedPatient.gender}</div>
                {selectedPatient.allergies && (
                  <div className="mt-1 flex items-center gap-1 text-xs text-red-600 font-bold uppercase tracking-wider">
                    <AlertCircle size={12} /> Allergy: {selectedPatient.allergies}
                  </div>
                )}
              </div>
            </div>
            <button 
              onClick={() => setSelectedPatient(null)}
              className="text-sm font-bold text-blue-600 hover:underline"
            >
              Change
            </button>
          </div>
        )}
      </section>

      {/* Audio Recorder Section (Matching Image) */}
      <section className="bg-white text-slate-800 p-10 rounded-[2.5rem] shadow-sm space-y-8 border border-slate-100">
        <div className="space-y-2">
          <h3 className="text-2xl font-bold flex items-center gap-3 text-slate-900 tracking-tight">
            <Volume2 className="text-indigo-600" /> Audio Recorder
          </h3>
          <p className="text-slate-500 text-sm font-medium">Use one audio input flow: record from mic or upload audio, then view transcript and generate SOAP.</p>
        </div>

        <div className="bg-slate-50/50 p-8 rounded-[2rem] border border-slate-100 space-y-8">
          {micPermissionError && (
            <div className="bg-rose-50 border border-rose-100 p-5 rounded-2xl flex items-start gap-4 text-rose-600 text-sm animate-in fade-in slide-in-from-top-4">
              <AlertCircle size={20} className="shrink-0 mt-0.5" />
              <div className="flex-1">
                <p className="font-bold text-rose-900">Microphone Error</p>
                <p className="font-medium mt-1">{micPermissionError}</p>
              </div>
              <button onClick={() => setMicPermissionError(null)} className="text-rose-400 hover:text-rose-600 transition-colors">
                <X size={20} />
              </button>
            </div>
          )}
          <div className="space-y-6">
            <div className="flex items-center justify-between">
              <div className="space-y-1">
                <h4 className="font-bold text-xl text-slate-900">Audio Input</h4>
                <p className="text-slate-500 text-sm font-medium">Capture from microphone or upload a file.</p>
              </div>
              <div className="flex items-center gap-4">
                <button 
                  onClick={isRecording ? stopRecording : startRecording}
                  className={`flex items-center gap-3 px-10 py-5 rounded-2xl font-bold transition-all shadow-xl ${
                    isRecording 
                      ? 'bg-rose-500 hover:bg-rose-600 text-white ring-8 ring-rose-500/10' 
                      : 'bg-indigo-600 hover:bg-indigo-700 text-white shadow-indigo-200'
                  }`}
                >
                  {isRecording ? (
                    <>
                      <div className="w-3 h-3 bg-white rounded-full animate-pulse" />
                      <span>Stop Recording ({formatTime(recordingTime)})</span>
                    </>
                  ) : (
                    <>
                      <Mic size={22} />
                      <span>Start Recording</span>
                    </>
                  )}
                </button>
              </div>
            </div>
          </div>

          <div className="space-y-6 pt-8 border-t border-slate-200/60">
            <div className="flex items-center justify-between">
              <div className="space-y-1">
                <h4 className="font-bold text-sm uppercase tracking-widest text-slate-400">Upload Audio File</h4>
                <p className="text-slate-500 text-xs font-medium">Supported formats: MP3, WAV, M4A, WEBM</p>
              </div>
              <div className="flex items-center gap-4">
                <label className="bg-emerald-500 hover:bg-emerald-600 text-white px-8 py-3 rounded-xl font-bold cursor-pointer transition-all text-sm shadow-lg shadow-emerald-100 flex items-center gap-2">
                  <Upload size={18} />
                  Choose File
                  <input type="file" accept="audio/*" className="hidden" onChange={handleAudioUpload} />
                </label>
                <span className="text-slate-500 text-sm font-bold">{audioBlob instanceof File ? audioBlob.name : audioBlob ? 'Recorded clip.webm' : 'No file chosen'}</span>
              </div>
            </div>
            <div className="flex gap-6 text-[10px] font-bold uppercase tracking-widest text-slate-400">
              <div className="flex items-center gap-2">
                <div className={`w-2 h-2 rounded-full ${recorderStatus === 'idle' ? 'bg-slate-300' : 'bg-indigo-500'}`}></div>
                Recorder: {recorderStatus}
              </div>
              <div className="flex items-center gap-2">
                <div className={`w-2 h-2 rounded-full ${transcriptStatus === 'idle' ? 'bg-slate-300' : 'bg-emerald-500'}`}></div>
                Transcript: {transcriptStatus}
              </div>
            </div>
          </div>

          {audioUrl && (
            <div className="space-y-6 pt-8 border-t border-slate-200/60 animate-in fade-in slide-in-from-bottom-4">
              <div className="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
                <audio src={audioUrl} controls className="w-full h-12" />
              </div>
              <div className="flex items-center justify-between">
                <span className="text-xs text-slate-400 font-bold uppercase tracking-wider">
                  Recorded clip: {(audioBlob?.size || 0 / 1024).toFixed(1)} KB • webm/opus
                </span>
                <div className="flex gap-3">
                  <button 
                    onClick={downloadRecording}
                    className="bg-amber-500 hover:bg-amber-600 text-white px-6 py-2.5 rounded-xl font-bold text-xs flex items-center gap-2 transition-all shadow-lg shadow-amber-100"
                  >
                    <Download size={16} /> Download
                  </button>
                  <button 
                    onClick={clearRecording}
                    className="bg-rose-50 hover:bg-rose-100 text-rose-600 px-6 py-2.5 rounded-xl font-bold text-xs flex items-center gap-2 transition-all border border-rose-100"
                  >
                    <X size={16} /> Delete
                  </button>
                </div>
              </div>
            </div>
          )}
        </div>

        <div className="space-y-6">
          <div className="flex items-center justify-between">
            <h4 className="text-xl font-bold text-slate-900 tracking-tight">Live Audio Transcript</h4>
            <div className="flex gap-3">
              <button 
                onClick={() => {
                  if (transcript) {
                    const utterance = new SpeechSynthesisUtterance(transcript);
                    window.speechSynthesis.speak(utterance);
                  }
                }}
                className="bg-indigo-50 text-indigo-600 px-6 py-2 rounded-xl font-bold text-xs hover:bg-indigo-100 transition-all border border-indigo-100 flex items-center gap-2"
              >
                <Play size={14} fill="currentColor" /> Listen
              </button>
              <button 
                onClick={() => window.speechSynthesis.cancel()}
                className="bg-slate-100 text-slate-600 px-6 py-2 rounded-xl font-bold text-xs hover:bg-slate-200 transition-all flex items-center gap-2"
              >
                <Square size={14} fill="currentColor" /> Stop
              </button>
              <button 
                onClick={() => setTranscript('')}
                className="bg-rose-50 text-rose-600 px-6 py-2 rounded-xl font-bold text-xs hover:bg-rose-100 transition-all border border-rose-100 flex items-center gap-2"
              >
                <X size={14} /> Clear
              </button>
            </div>
          </div>
          <div className="bg-slate-50/50 border border-slate-100 rounded-[2rem] p-8 min-h-[250px] relative group shadow-inner">
            <textarea 
              className="w-full bg-transparent border-none outline-none text-slate-700 text-base leading-relaxed resize-none h-48 scrollbar-hide font-medium"
              value={transcript}
              onChange={(e) => setTranscript(e.target.value)}
              placeholder="Transcript will appear here as you speak or after upload..."
            />
            <div className="absolute bottom-6 left-8 flex items-center gap-2">
              <div className={`w-2 h-2 rounded-full ${transcriptStatus === 'completed' ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse'}`}></div>
              <span className="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                Status: {transcriptStatus}
              </span>
            </div>
          </div>
        </div>
      </section>

      {/* Consultation Details */}
      <section className="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-8">
        <div className="grid md:grid-cols-2 gap-8">
          <div className="space-y-4">
            <label className="text-lg font-bold text-slate-800 flex items-center gap-2">
              <Clipboard size={20} className="text-blue-600" /> Chief Complaint
            </label>
            <input 
              type="text" 
              placeholder="Primary reason for visit..."
              className="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition-all"
              value={chiefComplaint}
              onChange={(e) => setChiefComplaint(e.target.value)}
            />
          </div>
          <div className="space-y-4">
            <label className="text-lg font-bold text-slate-800 flex items-center gap-2">
              <Activity size={20} className="text-blue-600" /> Vitals
            </label>
            <div className="grid grid-cols-3 gap-3">
              <div className="space-y-1">
                <div className="text-[10px] font-bold text-slate-400 uppercase">BP</div>
                <input 
                  type="text" 
                  placeholder="120/80"
                  className="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500"
                  value={vitals.blood_pressure}
                  onChange={(e) => setVitals({...vitals, blood_pressure: e.target.value})}
                />
              </div>
              <div className="space-y-1">
                <div className="text-[10px] font-bold text-slate-400 uppercase">HR</div>
                <input 
                  type="text" 
                  placeholder="72"
                  className="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500"
                  value={vitals.heart_rate}
                  onChange={(e) => setVitals({...vitals, heart_rate: e.target.value})}
                />
              </div>
              <div className="space-y-1">
                <div className="text-[10px] font-bold text-slate-400 uppercase">Temp</div>
                <input 
                  type="text" 
                  placeholder="36.5"
                  className="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500"
                  value={vitals.temperature}
                  onChange={(e) => setVitals({...vitals, temperature: e.target.value})}
                />
              </div>
            </div>
          </div>
        </div>

        <div className="space-y-4">
          <div className="flex items-center justify-between">
            <label className="text-lg font-bold text-slate-800 flex items-center gap-2">
              <Mic size={20} className="text-blue-600" /> Consultation Transcript
            </label>
            <button 
              onClick={handleAnalyze}
              disabled={!transcript || isAnalyzing}
              className="flex items-center gap-2 bg-blue-50 text-blue-600 px-4 py-2 rounded-xl font-bold text-sm hover:bg-blue-100 transition-colors disabled:opacity-50"
            >
              {isAnalyzing ? (
                <div className="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
              ) : (
                <Sparkles size={16} />
              )}
              AI Analyze
            </button>
          </div>
          <textarea 
            rows={6}
            placeholder="Paste transcript or start recording..."
            className="w-full p-6 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all resize-none"
            value={transcript}
            onChange={(e) => setTranscript(e.target.value)}
          />
        </div>

        <div className="grid md:grid-cols-2 gap-8">
          <div className="space-y-4">
            <label className="text-lg font-bold text-slate-800 flex items-center gap-2">
              <Activity size={20} className="text-blue-600" /> Identified Symptoms
            </label>
            <textarea 
              rows={4}
              placeholder="Symptoms will appear here after analysis..."
              className="w-full p-6 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all resize-none"
              value={symptoms}
              onChange={(e) => setSymptoms(e.target.value)}
            />
          </div>
          <div className="space-y-4">
            <label className="text-lg font-bold text-slate-800 flex items-center gap-2">
              <FileText size={20} className="text-blue-600" /> Doctor Notes
            </label>
            <textarea 
              rows={4}
              placeholder="Add your clinical notes here..."
              className="w-full p-6 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all resize-none"
              value={doctorNotes}
              onChange={(e) => setDoctorNotes(e.target.value)}
            />
          </div>
        </div>

        <div className="space-y-4">
          <label className="text-lg font-bold text-slate-800 flex items-center gap-2">
            <Clipboard size={20} className="text-blue-600" /> AI Generated SOAP Notes
          </label>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div className="bg-slate-50 p-4 rounded-2xl border border-slate-100">
              <div className="text-xs font-bold text-blue-600 uppercase mb-1">Subjective</div>
              <textarea 
                className="w-full bg-transparent border-none outline-none text-slate-700 text-sm leading-relaxed resize-none focus:ring-0 p-0"
                value={soap.subjective}
                onChange={(e) => setSoap({...soap, subjective: e.target.value})}
                rows={3}
                placeholder="Subjective notes..."
              />
            </div>
            <div className="bg-slate-50 p-4 rounded-2xl border border-slate-100">
              <div className="text-xs font-bold text-blue-600 uppercase mb-1">Objective</div>
              <textarea 
                className="w-full bg-transparent border-none outline-none text-slate-700 text-sm leading-relaxed resize-none focus:ring-0 p-0"
                value={soap.objective}
                onChange={(e) => setSoap({...soap, objective: e.target.value})}
                rows={3}
                placeholder="Objective notes..."
              />
            </div>
            <div className="bg-slate-50 p-4 rounded-2xl border border-slate-100">
              <div className="text-xs font-bold text-blue-600 uppercase mb-1">Assessment</div>
              <textarea 
                className="w-full bg-transparent border-none outline-none text-slate-700 text-sm leading-relaxed resize-none focus:ring-0 p-0"
                value={soap.assessment}
                onChange={(e) => setSoap({...soap, assessment: e.target.value})}
                rows={3}
                placeholder="Assessment notes..."
              />
            </div>
            <div className="bg-slate-50 p-4 rounded-2xl border border-slate-100">
              <div className="text-xs font-bold text-indigo-600 uppercase mb-1">Plan</div>
              <textarea 
                className="w-full bg-transparent border-none outline-none text-slate-700 text-sm leading-relaxed resize-none focus:ring-0 p-0"
                value={soap.plan}
                onChange={(e) => setSoap({...soap, plan: e.target.value})}
                rows={3}
                placeholder="Plan notes..."
              />
            </div>
          </div>
        </div>

        <div className="space-y-4">
          <label className="text-lg font-bold text-slate-800 flex items-center gap-2">
            <Upload size={20} className="text-indigo-600" /> Attachments (Optional)
          </label>
          <div className="border-2 border-dashed border-slate-100 rounded-2xl p-8 text-center text-slate-400 hover:border-indigo-200 hover:bg-indigo-50 transition-all cursor-pointer">
            <Upload className="mx-auto mb-2" size={32} />
            <p className="font-medium">Drag & drop files or click to upload</p>
            <p className="text-xs mt-1">PDF, JPG, PNG (Max 10MB)</p>
          </div>
        </div>
      </section>

      <div className="flex justify-end gap-4">
        <button 
          onClick={onBack || onComplete}
          className="px-8 py-4 rounded-2xl font-bold text-slate-600 hover:bg-slate-100 transition-all"
        >
          Cancel
        </button>
        <button 
          onClick={handleFinish}
          disabled={!selectedPatient || isSaving}
          className="bg-indigo-600 text-white px-12 py-4 rounded-2xl font-bold text-lg hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-200 flex items-center gap-2 disabled:opacity-50"
        >
          {isSaving ? (
            <div className="animate-spin rounded-full h-5 w-5 border-b-2 border-white"></div>
          ) : (
            <CheckCircle size={20} />
          )}
          Finish Consultation
        </button>
      </div>

      {/* Add Patient Modal */}
      {showAddPatient && (
        <div className="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
          <div className="bg-white rounded-[2rem] w-full max-w-lg overflow-hidden shadow-2xl border border-slate-100">
            <div className="p-8 border-b border-slate-100 flex items-center justify-between">
              <h3 className="text-xl font-bold text-slate-800">Add New Patient</h3>
              <button onClick={() => setShowAddPatient(false)} className="text-slate-400 hover:text-slate-600">
                <X size={24} />
              </button>
            </div>
            <div className="p-8 space-y-6">
              <div className="space-y-2">
                <label className="text-sm font-bold text-slate-500 uppercase tracking-wider">Full Name</label>
                <input 
                  type="text" 
                  className="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500"
                  value={newPatient.name}
                  onChange={(e) => setNewPatient({...newPatient, name: e.target.value})}
                />
              </div>
              <div className="grid grid-cols-2 gap-6">
                <div className="space-y-2">
                  <label className="text-sm font-bold text-slate-500 uppercase tracking-wider">Date of Birth</label>
                  <input 
                    type="date" 
                    className="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500"
                    value={newPatient.dob}
                    onChange={(e) => setNewPatient({...newPatient, dob: e.target.value})}
                  />
                </div>
                <div className="space-y-2">
                  <label className="text-sm font-bold text-slate-500 uppercase tracking-wider">Gender</label>
                  <select 
                    className="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500"
                    value={newPatient.gender}
                    onChange={(e) => setNewPatient({...newPatient, gender: e.target.value})}
                  >
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                  </select>
                </div>
              </div>
              <div className="grid grid-cols-2 gap-6">
                <div className="space-y-2">
                  <label className="text-sm font-bold text-slate-500 uppercase tracking-wider">Height (cm)</label>
                  <input 
                    type="text" 
                    className="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="e.g. 175"
                    value={newPatient.height}
                    onChange={(e) => setNewPatient({...newPatient, height: e.target.value})}
                  />
                </div>
                <div className="space-y-2">
                  <label className="text-sm font-bold text-slate-500 uppercase tracking-wider">Weight (kg)</label>
                  <input 
                    type="text" 
                    className="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="e.g. 70"
                    value={newPatient.weight}
                    onChange={(e) => setNewPatient({...newPatient, weight: e.target.value})}
                  />
                </div>
              </div>
              <div className="space-y-2">
                <label className="text-sm font-bold text-slate-500 uppercase tracking-wider">Contact Info</label>
                <input 
                  type="text" 
                  className="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500"
                  placeholder="Phone or Email"
                  value={newPatient.contact}
                  onChange={(e) => setNewPatient({...newPatient, contact: e.target.value})}
                />
              </div>
              <div className="space-y-2">
                <label className="text-sm font-bold text-slate-500 uppercase tracking-wider">Allergies (Optional)</label>
                <input 
                  type="text" 
                  className="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-indigo-500"
                  placeholder="e.g. Penicillin"
                  value={newPatient.allergies}
                  onChange={(e) => setNewPatient({...newPatient, allergies: e.target.value})}
                />
              </div>
              <button 
                onClick={handleAddPatient}
                className="w-full bg-indigo-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100"
              >
                Save Patient
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}


