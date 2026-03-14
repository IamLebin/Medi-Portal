<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MediPortal - Clinical Assistant</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        slate: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        },
                        indigo: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        },
                        emerald: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        },
                        red: {
                            50: '#fef2f2',
                            100: '#fee2e2',
                            200: '#fecaca',
                            300: '#fca5a5',
                            400: '#f87171',
                            500: '#ef4444',
                            600: '#dc2626',
                            700: '#b91c1c',
                            800: '#991b1b',
                            900: '#7f1d1d',
                        },
                    },
                },
            },
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    @if (file_exists(public_path('mix-manifest.json')))
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    @endif
</head>
<body class="antialiased bg-slate-50 text-slate-900">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-slate-50 border-r border-slate-200 flex flex-col">
            <div class="p-6 flex items-center gap-3">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m-6-6h12"></path>
                    </svg>
                </div>
                <span class="font-bold text-slate-900 text-3xl tracking-tight">MediPortal</span>
            </div>

            <nav class="flex-1 p-4 space-y-2">
                <a href="{{ url('/') }}" class="flex items-center gap-3 w-full p-3 rounded-xl transition-all {{ request()->is('/') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ url('/consultations') }}" class="flex items-center gap-3 w-full p-3 rounded-xl transition-all {{ request()->is('consultations*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span class="font-medium">Consultations</span>
                </a>
                <a href="{{ url('/patients') }}" class="flex items-center gap-3 w-full p-3 rounded-xl transition-all {{ request()->is('patients*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span class="font-medium">Patients</span>
                </a>
                <a href="{{ url('/reports') }}" class="flex items-center gap-3 w-full p-3 rounded-xl transition-all {{ request()->is('reports*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span class="font-medium">Reports</span>
                </a>
                <a href="{{ url('/settings') }}" class="flex items-center gap-3 w-full p-3 rounded-xl transition-all {{ request()->is('settings*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'text-slate-600 hover:bg-slate-100' }}">
                    <span class="font-medium">Settings</span>
                </a>
            </nav>

            <div class="p-4 m-4 bg-white rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-emerald-100 text-emerald-700 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-900">City General</p>
                        <p class="text-[10px] text-slate-500">North Wing</p>
                    </div>
                </div>
            </div>
        </aside>

        <main class="flex-1 flex flex-col h-screen overflow-hidden bg-white">
            <header class="h-16 bg-white border-b border-slate-100 flex items-center justify-between px-8 shrink-0">
                <h1 class="text-xl font-bold text-indigo-900 tracking-tight">MediPortal</h1>
                <div class="flex items-center gap-6">
                    <div class="relative hidden lg:block">
                        <input type="text" placeholder="Search patients, records, or appointments..." class="pl-4 pr-4 py-2 bg-slate-100 border-none rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 w-96 transition-all" />
                    </div>
                    <div class="flex items-center gap-3 ml-2">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-bold text-slate-900 leading-none">Dr. Smith</p>
                            <p class="text-[10px] text-slate-500 mt-1">Senior Oncologist</p>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-indigo-100 overflow-hidden border border-indigo-200"></div>
                    </div>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto bg-slate-50/50">
                <div class="max-w-7xl mx-auto p-8">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    @if (! file_exists(public_path('mix-manifest.json')))
        <div class="fixed bottom-4 right-4 rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800">
            Frontend assets are not built yet. Run <strong>npm install</strong> and <strong>npm run development</strong>.
        </div>
    @endif

    @if (file_exists(public_path('mix-manifest.json')))
        <script src="{{ mix('js/app.js') }}" defer></script>
    @endif
</body>
</html>