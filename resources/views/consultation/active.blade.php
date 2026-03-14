<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<meta name="csrf-token" content="{{ csrf_token() }}"/>
<title>MediPortal - Active Consultation</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "tertiary-fixed-dim": "#ffb4a9",
              "on-primary-fixed": "#001847",
              "secondary-fixed-dim": "#77da9f",
              "on-error-container": "#93000a",
              "surface-bright": "#f8f9fa",
              "surface-container-lowest": "#ffffff",
              "on-primary-fixed-variant": "#0040a1",
              "on-primary-container": "#ced9ff",
              "tertiary-fixed": "#ffdad5",
              "surface-dim": "#d9dadb",
              "surface-container-highest": "#e1e3e4",
              "surface-variant": "#e1e3e4",
              "primary-fixed-dim": "#b2c5ff",
              "inverse-surface": "#2e3132",
              "inverse-primary": "#b2c5ff",
              "background": "#f8f9fa",
              "outline": "#737785",
              "surface-tint": "#0856cf",
              "on-surface": "#191c1d",
              "on-background": "#191c1d",
              "surface": "#f8f9fa",
              "secondary-container": "#90f4b7",
              "inverse-on-surface": "#f0f1f2",
              "tertiary-container": "#bc1813",
              "on-tertiary-fixed-variant": "#930004",
              "tertiary": "#940004",
              "primary-container": "#0b57d0",
              "on-secondary-fixed": "#002110",
              "on-surface-variant": "#424654",
              "on-secondary-container": "#007144",
              "primary-fixed": "#dae2ff",
              "primary": "#0041a2",
              "error-container": "#ffdad6",
              "secondary": "#006d41",
              "on-tertiary": "#ffffff",
              "on-primary": "#ffffff",
              "on-secondary-fixed-variant": "#00522f",
              "secondary-fixed": "#93f7ba",
              "on-tertiary-container": "#ffcec7",
              "on-error": "#ffffff",
              "error": "#ba1a1a",
              "on-tertiary-fixed": "#410001",
              "surface-container-low": "#f3f4f5",
              "on-secondary": "#ffffff",
              "outline-variant": "#c3c6d6",
              "surface-container": "#edeeef",
              "surface-container-high": "#e7e8e9"
            },
            fontFamily: {
              "headline": ["Inter"],
              "body": ["Inter"],
              "label": ["Inter"]
            },
            borderRadius: {"DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem"},
          },
        },
      }
    </script>
<style>
      .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
      }
      body { font-family: 'Inter', sans-serif; }
      .waveform-bar {
        animation: pulse 1.5s infinite ease-in-out;
      }
      @keyframes pulse {
        0%, 100% { height: 20%; }
        50% { height: 80%; }
      }
      .glass-panel {
        background: rgba(243, 244, 245, 0.8);
        backdrop-filter: blur(20px);
      }
    </style>
</head>
<body class="bg-surface text-on-surface min-h-screen flex flex-col overflow-y-auto">
<!-- TopNavBar -->
<header class="h-16 border-b border-outline-variant/15 bg-surface-container-lowest flex items-center justify-between px-6 z-30">
<div class="flex items-center gap-8">
<span class="text-primary font-bold text-xl">MediPortal</span>
<div class="flex items-center bg-surface-container-low px-4 py-2 rounded-xl w-80">
<span class="material-symbols-outlined text-on-surface-variant mr-2">search</span>
<input class="bg-transparent border-none focus:ring-0 text-sm w-full" placeholder="Search patient or records..." type="text"/>
</div>
</div>
<div class="flex items-center gap-4">
<button class="p-2 text-on-surface-variant hover:bg-surface-container rounded-full">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
</button>
<button class="p-2 text-on-surface-variant hover:bg-surface-container rounded-full">
<span class="material-symbols-outlined" data-icon="help">help</span>
</button>
<div class="h-8 w-8 rounded-full overflow-hidden bg-primary-fixed ml-2">
<img alt="Doctor Profile" class="w-full h-full object-cover" data-alt="Portrait of a medical professional doctor" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCe_CVRdUDNWQ1Y6dz_4_ds-0V4xZ_co9NzSjO1Amcfnb-JcvEwCuiffpeq2n8_cBURzkkGoEo_HIaycPzyP1YiHbO7yAcaPVQk1sntbhjkKTjw1jNcGY77Os6pgMlXL9GAcxAqaaBUDLuV6CGNYHRRNm9KwVWGwcDYGU05VkYcc8rcHJ6QWWEe1kJmlWXv7Yq5XoV8b067kjECfoOAPcrNxzq2nHhun3BSY7JtI5YiajJQumwelHqJdsTUUpPQBYEdpILpAd6r1DU"/>
</div>
</div>
</header>
<div class="flex flex-1 overflow-visible">
<!-- SideNavBar -->
<aside class="w-64 bg-surface-container-low border-r border-outline-variant/15 flex flex-col hidden lg:flex">
<nav class="flex-1 py-6 px-3 space-y-2">
<a class="flex items-center gap-3 px-4 py-3 rounded-xl text-on-surface-variant hover:bg-surface-container-high transition-colors" href="/dashboard">
<span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
<span class="font-medium">Dashboard</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-xl bg-primary text-on-primary shadow-lg shadow-primary/20 transition-colors" href="/consultation">
<span class="material-symbols-outlined" data-icon="medical_services">medical_services</span>
<span class="font-medium">Consultations</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-xl text-on-surface-variant hover:bg-surface-container-high transition-colors" href="/patients">
<span class="material-symbols-outlined" data-icon="group">group</span>
<span class="font-medium">Patients</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-xl text-on-surface-variant hover:bg-surface-container-high transition-colors" href="/reports">
<span class="material-symbols-outlined" data-icon="assessment">assessment</span>
<span class="font-medium">Reports</span>
</a>
<a class="flex items-center gap-3 px-4 py-3 rounded-xl text-on-surface-variant hover:bg-surface-container-high transition-colors" href="/settings">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
<span class="font-medium">Settings</span>
</a>
</nav>
<div class="p-4 mt-auto">
<div class="bg-surface-container-highest rounded-xl p-4">
<p class="text-xs font-bold text-on-surface-variant uppercase tracking-wider mb-2">System Status</p>
<div class="flex items-center gap-2">
<div class="h-2 w-2 rounded-full bg-secondary"></div>
<span class="text-sm font-medium">Cloud Sync Active</span>
</div>
</div>
</div>
</aside>
<!-- Main Content Area -->
<main class="flex-1 flex flex-col overflow-y-auto relative">
<!-- PageHeading -->
<div class="px-8 pt-8 pb-4 flex items-center justify-between">
<div>
<div class="flex items-center gap-3 mb-1">
<h1 class="text-3xl font-bold text-on-surface">Ambient Capture</h1>
<div id="recordingStatusBadge" class="flex items-center gap-2 bg-surface-container-highest text-on-surface-variant px-3 py-1 rounded-full text-xs font-bold">
<span id="recordingDot" class="w-1.5 h-1.5 rounded-full bg-outline"></span>
<span id="recordingStatusText">READY</span>
</div>
</div>
<p class="text-on-surface-variant">Clinical overview and patient updates</p>
</div>
<div class="flex items-center gap-3">
<div class="bg-surface-container-high px-4 py-2 rounded-xl flex items-center gap-2">
<span class="text-xs font-bold text-on-surface-variant">SESSION ID:</span>
<span class="text-sm font-mono font-bold">CX-902-B</span>
</div>
</div>
</div>
<div class="flex-1 flex overflow-hidden p-8 gap-8 min-h-0">
<!-- Transcript Canvas -->
<div class="flex-[3] flex flex-col gap-6 overflow-hidden min-h-0">
<!-- Audio Waveform Visualization -->
<button id="startRecordingCard" type="button" class="bg-surface-container-low border-2 border-dashed border-outline-variant/30 rounded-xl p-12 flex flex-col items-center justify-center text-center cursor-pointer hover:bg-surface-container-highest transition-colors">
<div class="h-20 w-20 rounded-full bg-primary text-on-primary shadow-xl shadow-primary/30 flex items-center justify-center hover:scale-105 transition-transform mb-6">
<span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">mic</span>
</div>
<h2 class="text-2xl font-bold text-on-surface mb-2">Start Consultation Recording</h2>
<p class="text-on-surface-variant max-w-md">Ensure the microphone is positioned correctly for best results. Click anywhere on this card or on the button below to begin capturing the visit.</p>
</button>
<!-- Live Transcript Card -->
<div class="flex-1 bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/10 overflow-hidden flex flex-col">
<div class="p-6 border-b border-outline-variant/10 flex justify-between items-center bg-surface-container-lowest">
<span class="text-sm font-bold uppercase tracking-wider text-on-surface-variant">Live Transcript</span>
<span id="recordingStatusLabel" class="text-xs text-on-surface-variant/60 italic font-medium">Ready to record</span>
</div>
<div id="waveformContainer" class="hidden p-6 bg-primary-container/10 border-b border-primary/20">
<div class="flex items-center justify-between gap-4">
<div class="flex items-center gap-2">
<span class="h-2 w-2 rounded-full bg-error animate-ping"></span>
<span class="text-xs font-bold text-primary" id="waveformStatus">Recording</span>
</div>
<div id="recordingControls" class="flex items-center gap-3">
<button id="pauseRecordingBtn" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-surface text-on-surface hover:bg-surface-container-high transition-colors">
<span class="material-symbols-outlined">pause</span>
<span class="text-xs font-semibold">Pause</span>
</button>
<button id="stopRecordingBtn" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-error text-on-error hover:bg-error-container transition-colors">
<span class="material-symbols-outlined">stop</span>
<span class="text-xs font-semibold">Stop</span>
</button>
</div>
</div>
<div class="mt-4 flex items-end justify-between gap-1">
<span class="w-1.5 h-10 bg-primary rounded-full animate-pulse" style="animation-duration: 1.2s"></span>
<span class="w-1.5 h-16 bg-primary rounded-full animate-pulse" style="animation-duration: 1.01s"></span>
<span class="w-1.5 h-12 bg-primary rounded-full animate-pulse" style="animation-duration: 1.4s"></span>
<span class="w-1.5 h-20 bg-primary rounded-full animate-pulse" style="animation-duration: 0.9s"></span>
<span class="w-1.5 h-14 bg-primary rounded-full animate-pulse" style="animation-duration: 1.1s"></span>
<span class="w-1.5 h-18 bg-primary rounded-full animate-pulse" style="animation-duration: 1.3s"></span>
</div>
</div>
<div id="transcriptPanel" class="p-6 overflow-y-auto space-y-6 flex-1 bg-white"><div id="transcriptPlaceholder" class="h-full flex flex-col items-center justify-center text-on-surface-variant/40 py-20">
<span class="material-symbols-outlined text-6xl mb-4">notes</span>
<p class="font-medium">Transcript will appear here once recording starts.</p>
</div></div>
<div id="audioReplayContainer" class="p-4 border-t border-outline-variant/10 bg-surface-container-lowest">
<p class="text-xs font-bold uppercase tracking-wider text-on-surface-variant mb-2">Recorded Audio Replay</p>
<audio id="recordedAudioPlayer" controls class="w-full"></audio>
<p id="recorded-audio-meta" class="mt-2 text-xs text-on-surface-variant">No audio available yet.</p>
<a id="download-recording" href="#" class="mt-3 hidden inline-flex rounded-lg bg-primary px-3 py-2 text-xs font-semibold text-on-primary hover:opacity-90 transition-opacity">Download Recording</a>
<label for="audio-upload" class="mt-4 block text-xs font-bold uppercase tracking-wider text-on-surface-variant">Upload Audio File</label>
<input id="audio-upload" type="file" accept="audio/*" class="mt-2 block w-full rounded-lg border border-outline-variant/20 bg-surface-container-low px-3 py-2 text-xs text-on-surface"/>
<p id="upload-file-name" class="mt-2 text-xs text-on-surface-variant">No file selected.</p>
<p id="upload-transcript-status" class="mt-1 text-xs text-on-surface-variant">Upload transcript: idle</p>
</div>
</div>
<!-- Manual Notes Section -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/10 overflow-hidden flex flex-col h-80">
<div class="p-6 border-b border-outline-variant/10 flex justify-between items-center bg-surface-container-lowest">
<span class="text-sm font-bold uppercase tracking-wider text-on-surface-variant">Manual Notes</span>
<span class="text-xs text-on-surface-variant/60 italic font-medium">Add your observations</span>
</div>
<div class="p-6 flex flex-col h-full">
<textarea id="manualNotesTextarea" class="w-full h-full bg-surface-container-low border border-outline-variant/20 rounded-xl p-4 text-sm text-on-surface placeholder:text-on-surface-variant focus:ring-2 focus:ring-primary/40 focus:border-primary resize-none" placeholder="Enter your clinical observations, notes, and observations here..."></textarea>
<div class="mt-4 flex justify-between items-center">
<div class="flex items-center gap-4 text-xs text-on-surface-variant">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-sm">schedule</span>
Auto-save enabled
</span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-sm">sync</span>
Last saved: Never
</span>
</div>
<button class="px-4 py-2 bg-primary text-on-primary rounded-lg text-sm font-medium hover:bg-primary-container transition-colors">
<span class="material-symbols-outlined text-sm mr-1">save</span>
Save Notes
</button>
</div>
</div>
</div>
</div>
<!-- Right Sidebar Quick Vitals -->
<div class="flex-1 flex flex-col gap-6">
<div class="bg-surface-container-low rounded-xl p-6 flex-1 flex flex-col">
<div class="flex items-center justify-between mb-6">
<h3 class="font-bold text-on-surface">Quick Vitals</h3>
<span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">bolt</span>
</div>
<div class="space-y-4">
<!-- Vital Card -->
<div class="bg-surface-container-lowest p-4 rounded-xl border-l-4 border-primary">
<div class="flex justify-between items-start mb-2">
<span class="text-xs font-bold text-on-surface-variant uppercase">Blood Pressure</span>
<span class="text-[10px] bg-tertiary-fixed text-on-tertiary-fixed px-2 py-0.5 rounded-full font-bold">DETECTED</span>
</div>
<div class="flex items-baseline gap-1">
<span id="bp-field" class="text-2xl font-bold text-on-surface">142/88</span>
<span class="text-xs text-on-surface-variant">mmHg</span>
</div>
<div class="mt-1 text-xs text-on-surface-variant">Temp: <span id="temp-field">--</span></div>
<div class="mt-2 text-xs text-error font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-sm">trending_up</span> Above Target
                                </div>
</div>
<div class="bg-surface-container-lowest p-4 rounded-xl border-l-4 border-outline-variant">
<div class="flex justify-between items-start mb-2">
<span class="text-xs font-bold text-on-surface-variant uppercase">Pulse Rate</span>
<span class="text-[10px] bg-surface-container-high text-on-surface-variant px-2 py-0.5 rounded-full font-bold">MANUAL</span>
</div>
<div class="flex items-baseline gap-1">
<span class="text-2xl font-bold text-on-surface">74</span>
<span class="text-xs text-on-surface-variant">bpm</span>
</div>
</div>
<div class="bg-surface-container-lowest p-4 rounded-xl border-l-4 border-outline-variant">
<div class="flex justify-between items-start mb-2">
<span class="text-xs font-bold text-on-surface-variant uppercase">Weight</span>
<span class="text-[10px] bg-secondary-container text-on-secondary-container px-2 py-0.5 rounded-full font-bold">SUGGESTED</span>
</div>
<div class="flex items-baseline gap-1">
<span class="text-2xl font-bold text-on-surface">186.4</span>
<span class="text-xs text-on-surface-variant">lbs</span>
</div>
<div class="mt-2 text-xs text-secondary font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-sm">trending_down</span> -2.1 lbs from last visit
                                </div>
</div>
<div class="bg-surface-container-lowest p-4 rounded-xl border-l-4 border-outline-variant">
<div class="flex justify-between items-start mb-2">
<span class="text-xs font-bold text-on-surface-variant uppercase">Height</span>
</div>
<div class="flex items-baseline gap-1">
<span class="text-2xl font-bold text-on-surface">5' 11"</span>
</div>
</div>
</div>
<!-- AI Suggestions Panel -->
<div class="mt-8 pt-6 border-t border-outline-variant/20">
<h4 class="text-xs font-bold text-on-surface-variant uppercase tracking-widest mb-4">AI Clinical Highlights</h4>
<div class="space-y-3">
<div class="p-3 bg-primary-fixed/30 rounded-lg text-sm text-on-primary-fixed-variant flex gap-3">
<span class="material-symbols-outlined text-sm mt-0.5">auto_awesome</span>
<p id="subjective-box">Patient mentioned "persistent headache" coinciding with PM readings.</p>
</div>
<div class="p-3 bg-surface-container-highest rounded-lg text-sm text-on-surface-variant flex gap-3">
<span class="material-symbols-outlined text-sm mt-0.5">medication</span>
<p id="plan-box">Potential medication intolerance; review Lisinopril dosage.</p>
</div>
</div>
</div>
</div>
</div>
</div>
<!-- Bottom Control Bar -->
<div class="h-24 glass-panel border-t border-outline-variant/15 px-8 flex items-center justify-between z-40" id="bottomControlBar">
<div class="flex items-center gap-6 invisible">
<div class="flex flex-col">
<span class="text-xs font-bold text-on-surface-variant uppercase">Recording Duration</span>
<span class="text-xl font-mono font-bold text-primary">00:04:32</span>
</div>
<div class="h-8 w-px bg-outline-variant/30 mx-2"></div>
<div class="flex items-center gap-3">
<div class="h-10 w-10 rounded-full bg-secondary-container flex items-center justify-center text-on-secondary-container">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">mic</span>
</div>
<span class="text-sm font-medium text-on-surface">Enhanced Ambient Focus</span>
</div>
</div>
<div class="flex items-center gap-4">
<button id="startRecordingBtn" class="flex items-center gap-2 px-10 py-3 rounded-xl font-bold text-on-primary bg-primary shadow-lg shadow-primary/20 hover:opacity-90 transition-opacity">
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">fiber_manual_record</span>
  Start Recording
</button>
<button id="stopRecordingBtnMain" class="flex items-center gap-2 px-8 py-3 rounded-xl font-bold text-on-error bg-error hover:opacity-90 transition-opacity disabled:opacity-40 disabled:cursor-not-allowed" disabled>
<span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">stop</span>
  Stop Recording
</button></div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const card = document.getElementById('startRecordingCard');
    const btn = document.getElementById('startRecordingBtn');
    const stopMainBtn = document.getElementById('stopRecordingBtnMain');
    const pauseBtn = document.getElementById('pauseRecordingBtn');
    const stopBtn = document.getElementById('stopRecordingBtn');
    const statusBadge = document.getElementById('recordingStatusBadge');
    const statusText = document.getElementById('recordingStatusText');
    const statusLabel = document.getElementById('recordingStatusLabel');
    const recordingDot = document.getElementById('recordingDot');
    const waveform = document.getElementById('waveformContainer');
    const controls = document.getElementById('recordingControls');
    const waveformStatus = document.getElementById('waveformStatus');
    const transcriptPanel = document.getElementById('transcriptPanel');
    const transcriptPlaceholder = document.getElementById('transcriptPlaceholder');
    const manualNotesTextarea = document.getElementById('manualNotesTextarea');
    const audioReplayContainer = document.getElementById('audioReplayContainer');
    const recordedAudioPlayer = document.getElementById('recordedAudioPlayer');
    const recordedAudioMeta = document.getElementById('recorded-audio-meta');
    const downloadRecording = document.getElementById('download-recording');
    const audioUploadInput = document.getElementById('audio-upload');
    const uploadFileName = document.getElementById('upload-file-name');
    const uploadTranscriptStatus = document.getElementById('upload-transcript-status');
    const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : '';
    const appBasePath = "{{ request()->getBasePath() }}";
    const generateSoapApiUrl = (appBasePath ? appBasePath : '') + '/api/generate-soap';

    const SpeechRecognitionClass = window.SpeechRecognition || window.webkitSpeechRecognition;
    const recognition = SpeechRecognitionClass ? new SpeechRecognitionClass() : null;

    let recorderStream = null;
    let mediaRecorder = null;
    let recordedChunks = [];
    let finalTranscript = '';
    let transcriptDisplay = null;
    let recordingObjectUrl = null;
    let uploadedAudioUrl = null;
    let isRecording = false;
    let isPaused = false;
    let isListening = false;
    let shouldKeepListening = false;

    const setRecordingState = (recording, paused) => {
      if (recording) {
        statusBadge.classList.remove('bg-surface-container-highest', 'text-on-surface-variant');
        statusBadge.classList.add('bg-error-container', 'text-on-error');
        recordingDot.classList.remove('bg-outline');
        recordingDot.classList.add('bg-error');
        statusText.textContent = paused ? 'PAUSED' : 'RECORDING';
        statusLabel.textContent = paused ? 'Recording paused' : 'Listening to microphone...';
        btn.disabled = true;
        if (stopMainBtn) {
          stopMainBtn.disabled = false;
        }
        waveform.classList.remove('hidden');
        controls.classList.remove('hidden');
        waveformStatus.textContent = paused ? 'Paused' : 'Recording';
        pauseBtn.innerHTML = paused
          ? '<span class="material-symbols-outlined">play_arrow</span><span class="text-xs font-semibold">Resume</span>'
          : '<span class="material-symbols-outlined">pause</span><span class="text-xs font-semibold">Pause</span>';
      } else {
        statusBadge.classList.remove('bg-error-container', 'text-on-error');
        statusBadge.classList.add('bg-surface-container-highest', 'text-on-surface-variant');
        recordingDot.classList.remove('bg-error');
        recordingDot.classList.add('bg-outline');
        statusText.textContent = 'READY';
        statusLabel.textContent = 'Ready to record';
        btn.disabled = false;
        if (stopMainBtn) {
          stopMainBtn.disabled = true;
        }
        waveform.classList.add('hidden');
        controls.classList.add('hidden');
        waveformStatus.textContent = 'Recording';
      }
    };

    const ensureTranscriptDisplay = () => {
      if (transcriptDisplay) return transcriptDisplay;
      if (transcriptPlaceholder) {
        transcriptPlaceholder.classList.add('hidden');
      }

      const textarea = document.createElement('textarea');
      textarea.id = 'transcript-display';
      textarea.className = 'w-full h-full min-h-[220px] bg-transparent border-none resize-none focus:ring-0 text-sm text-on-surface';
      textarea.placeholder = 'Your speech appears here from microphone audio.';
      textarea.readOnly = true;

      transcriptPanel.appendChild(textarea);
      transcriptDisplay = textarea;
      return textarea;
    };

    const renderTranscript = (value) => {
      finalTranscript = value || '';
      const target = ensureTranscriptDisplay();
      target.value = finalTranscript;
      target.scrollTop = target.scrollHeight;
    };

    const processMockAI = () => {
      const transcriptEl = document.getElementById('transcript-display');
      if (!transcriptEl) return;

      const text = transcriptEl.value.toLowerCase();
      const bpField = document.getElementById('bp-field');
      const tempField = document.getElementById('temp-field');
      const subjectiveBox = document.getElementById('subjective-box');
      const planBox = document.getElementById('plan-box');

      const bpMatch = text.match(/(\d{2,3}\/\d{2,3})/);
      if (bpMatch && bpField) bpField.innerText = bpMatch[0];

      const tempMatch = text.match(/(\d{2}\.?\d?)\s*(degree|celsius)/);
      if (tempMatch && tempField) tempField.innerText = tempMatch[1] + '°C';

      if (subjectiveBox) {
        subjectiveBox.innerText = 'Patient reports: ' + (text.split('patient says')[1] || 'Consultation in progress...');
      }

      if (planBox && text.includes('prescribe')) {
        const afterPrescribe = text.split('prescribe')[1] || '';
        planBox.innerText = 'Prescribed: ' + (afterPrescribe.split('.')[0] || '').trim();
      }
    };

    const stopRecorderTracks = () => {
      if (!recorderStream) return;
      recorderStream.getTracks().forEach((track) => track.stop());
      recorderStream = null;
    };

    const chooseMimeType = () => {
      const candidates = ['audio/webm;codecs=opus', 'audio/webm', 'audio/mp4'];
      for (const type of candidates) {
        if (window.MediaRecorder && MediaRecorder.isTypeSupported && MediaRecorder.isTypeSupported(type)) {
          return type;
        }
      }
      return '';
    };

    const setReplayAudio = (blob, fileName) => {
      if (recordingObjectUrl) URL.revokeObjectURL(recordingObjectUrl);
      recordingObjectUrl = URL.createObjectURL(blob);

      audioReplayContainer.classList.remove('hidden');
      recordedAudioPlayer.src = recordingObjectUrl;
      recordedAudioPlayer.load();

      const sizeInKb = (blob.size / 1024).toFixed(1);
      recordedAudioMeta.textContent = 'Recorded clip: ' + sizeInKb + ' KB (' + (blob.type || 'audio/webm') + ')';
      downloadRecording.href = recordingObjectUrl;
      downloadRecording.download = fileName || 'recorded-audio.webm';
      downloadRecording.classList.remove('hidden');
    };

    const setUploadStatus = (text) => {
      uploadTranscriptStatus.textContent = text;
    };

    const stopListening = () => {
      if (!recognition) return;
      shouldKeepListening = false;
      if (!isListening) return;
      try {
        recognition.stop();
      } catch (e) {
      }
    };

    const startListening = () => {
      if (!recognition) return;
      if (!window.isSecureContext) {
        statusLabel.textContent = 'Speech recognition requires HTTPS or localhost.';
        return;
      }

      shouldKeepListening = true;
      if (isListening) return;
      try {
        recognition.start();
      } catch (e) {
        if (!(e && e.name === 'InvalidStateError')) {
          statusLabel.textContent = 'Unable to start microphone transcription.';
        }
      }
    };

    const extractSoapText = (payload) => {
      const soap = payload && payload.soap && typeof payload.soap === 'object' ? payload.soap : null;
      if (!soap) return '';
      const parts = [
        ['Subjective', soap.subjective],
        ['Objective', soap.objective],
        ['Assessment', soap.assessment],
        ['Plan', soap.plan],
      ];
      return parts
        .filter(([, v]) => typeof v === 'string' && v.trim() !== '')
        .map(([k, v]) => k + ':\n' + v.trim())
        .join('\n\n');
    };

    const generateSoapFromTranscript = async () => {
      if (!finalTranscript || !finalTranscript.trim()) {
        statusLabel.textContent = 'No speech transcript yet. Speak first, then stop recording.';
        return;
      }

      statusLabel.textContent = 'Generating SOAP note...';

      const soapRes = await fetch(generateSoapApiUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
          'Accept': 'application/json',
        },
        credentials: 'same-origin',
        body: JSON.stringify({ transcript: finalTranscript }),
      });

      const soapPayload = await soapRes.json();
      if (!soapRes.ok) {
        throw new Error(soapPayload.message || 'SOAP generation failed.');
      }

      const soapText = extractSoapText(soapPayload);
      if (manualNotesTextarea && soapText) {
        manualNotesTextarea.value = soapText;
      }

      statusLabel.textContent = 'SOAP note generated from live speech transcript.';
    };

    const startRecording = async () => {
      if (isRecording) return;

      ensureTranscriptDisplay();
      renderTranscript('');
      recordedChunks = [];

      if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        statusLabel.textContent = 'Microphone API is not supported in this browser.';
        return;
      }

      try {
        recorderStream = await navigator.mediaDevices.getUserMedia({ audio: true });
        const mimeType = chooseMimeType();
        mediaRecorder = mimeType ? new MediaRecorder(recorderStream, { mimeType }) : new MediaRecorder(recorderStream);

        mediaRecorder.ondataavailable = (event) => {
          if (event.data && event.data.size > 0) {
            recordedChunks.push(event.data);
          }
        };

        mediaRecorder.onerror = () => {
          statusLabel.textContent = 'Recorder error. Please try again.';
        };

        mediaRecorder.onstop = async () => {
          stopRecorderTracks();

          const blobType = mediaRecorder.mimeType || mimeType || 'audio/webm';
          const audioBlob = new Blob(recordedChunks, { type: blobType });

          if (!audioBlob || audioBlob.size === 0) {
            statusLabel.textContent = 'No audio captured. Please try again and speak clearly.';
            return;
          }

          setReplayAudio(audioBlob, 'recorded-audio.webm');

          try {
            await generateSoapFromTranscript();
          } catch (error) {
            statusLabel.textContent = 'Audio saved. ' + (error && error.message ? error.message : 'Backend processing failed.');
          }
        };

        mediaRecorder.start(250);
      } catch (error) {
        stopRecorderTracks();
        statusLabel.textContent = 'Microphone permission denied or unavailable.';
        return;
      }

      isRecording = true;
      isPaused = false;
      setRecordingState(true, false);
      startListening();
    };

    const stopRecording = () => {
      if (mediaRecorder && mediaRecorder.state !== 'inactive') {
        try {
          mediaRecorder.requestData();
        } catch (e) {
        }
        mediaRecorder.stop();
      } else {
        stopRecorderTracks();
      }

      stopListening();
      isRecording = false;
      isPaused = false;
      setRecordingState(false, false);
    };

    const togglePause = () => {
      if (!isRecording || !mediaRecorder) return;
      if (mediaRecorder.state === 'recording') {
        mediaRecorder.pause();
        stopListening();
        isPaused = true;
        setRecordingState(true, true);
      } else if (mediaRecorder.state === 'paused') {
        mediaRecorder.resume();
        startListening();
        isPaused = false;
        setRecordingState(true, false);
      }
    };

    if (recognition) {
      recognition.continuous = true;
      recognition.interimResults = true;
      recognition.lang = 'en-US';
      recognition.maxAlternatives = 1;

      recognition.onresult = (event) => {
        let interimTranscript = '';
        for (let i = event.resultIndex; i < event.results.length; ++i) {
          if (event.results[i].isFinal) {
            finalTranscript += event.results[i][0].transcript + ' ';
          } else {
            interimTranscript += event.results[i][0].transcript;
          }
        }
        const transcriptTarget = ensureTranscriptDisplay();
        transcriptTarget.value = finalTranscript + interimTranscript;
        transcriptTarget.scrollTop = transcriptTarget.scrollHeight;
        processMockAI();
      };

      recognition.onstart = () => {
        isListening = true;
        if (isRecording && !isPaused) {
          statusLabel.textContent = 'Recording and transcribing...';
        }
      };

      recognition.onend = () => {
        isListening = false;
        if (shouldKeepListening && isRecording) {
          try { recognition.start(); } catch (_) {}
        }
      };

      recognition.onerror = (event) => {
        if (event.error === 'not-allowed' || event.error === 'service-not-allowed') {
          shouldKeepListening = false;
          statusLabel.textContent = 'Microphone permission denied for live transcription.';
        }
      };
    } else {
      statusLabel.textContent = 'Speech transcription is not supported in this browser, but audio recording still works.';
    }

    if (audioUploadInput) {
      audioUploadInput.addEventListener('change', async (event) => {
        const file = event.target.files && event.target.files[0] ? event.target.files[0] : null;

        if (!file) {
          uploadFileName.textContent = 'No file selected.';
          setUploadStatus('Upload transcript: idle');
          return;
        }

        uploadFileName.textContent = 'Selected: ' + file.name;

        if (uploadedAudioUrl) URL.revokeObjectURL(uploadedAudioUrl);
        uploadedAudioUrl = URL.createObjectURL(file);
        audioReplayContainer.classList.remove('hidden');
        recordedAudioPlayer.src = uploadedAudioUrl;
        recordedAudioPlayer.load();
        const sizeInKb = (file.size / 1024).toFixed(1);
        recordedAudioMeta.textContent = 'Uploaded clip: ' + sizeInKb + ' KB (' + (file.type || 'audio/*') + ')';
        downloadRecording.href = uploadedAudioUrl;
        downloadRecording.download = file.name;
        downloadRecording.classList.remove('hidden');

        setUploadStatus('Upload transcript: preview only. Use Listen/Start for live speech-to-text.');
      });
    }

    ensureTranscriptDisplay();

    if (card) {
      card.addEventListener('click', () => {
        if (!isRecording) startRecording();
      });
    }

    if (btn) {
      btn.addEventListener('click', () => {
        if (!isRecording) startRecording();
      });
    }

    if (pauseBtn) {
      pauseBtn.addEventListener('click', togglePause);
    }

    if (stopBtn) {
      stopBtn.addEventListener('click', stopRecording);
    }

    if (stopMainBtn) {
      stopMainBtn.addEventListener('click', stopRecording);
    }
  });
</script>
</main>
</div>
<!-- BottomNavBar (Mobile Only) -->
<div class="lg:hidden h-16 bg-surface-container-lowest border-t border-outline-variant/15 flex items-center justify-around px-2 z-50">
<div class="flex flex-col items-center text-on-surface-variant">
<span class="material-symbols-outlined" data-icon="home">home</span>
<span class="text-[10px]">Home</span>
</div>
<div class="flex flex-col items-center text-primary">
<span class="material-symbols-outlined" data-icon="medical_services">medical_services</span>
<span class="text-[10px]">Consults</span>
</div>
<div class="flex flex-col items-center text-on-surface-variant">
<span class="material-symbols-outlined" data-icon="group">group</span>
<span class="text-[10px]">Patients</span>
</div>
<div class="flex flex-col items-center text-on-surface-variant">
<span class="material-symbols-outlined" data-icon="assessment">assessment</span>
<span class="text-[10px]">Reports</span>
</div>
<div class="flex flex-col items-center text-on-surface-variant">
<span class="material-symbols-outlined" data-icon="settings">settings</span>
<span class="text-[10px]">Settings</span>
</div>
</div>
</body></html>