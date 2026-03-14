<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MediPortal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-white border-r border-slate-200 hidden lg:flex lg:flex-col">
            <div class="p-6 border-b border-slate-100">
<<<<<<< HEAD
                <a href="{{ url('/') }}" class="text-xl font-bold text-indigo-700">MediPortal</a>
            </div>
            <nav class="p-4 space-y-2 text-sm font-semibold text-slate-700">
                <a href="{{ url('/') }}"
                   class="block px-4 py-2 rounded-lg transition-all
                          {{ request()->is('/')
                             ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-200'
                             : 'hover:bg-slate-100 text-slate-700' }}">
                    Dashboard
                </a>
                <a href="{{ url('/consultations') }}"
                   class="block px-4 py-2 rounded-lg transition-all
                          {{ request()->is('consultations*')
                             ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-200'
                             : 'hover:bg-slate-100 text-slate-700' }}">
                    Consultations
                </a>
                <a href="{{ url('/patients') }}"
                   class="block px-4 py-2 rounded-lg transition-all
                          {{ request()->is('patients*')
                             ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-200'
                             : 'hover:bg-slate-100 text-slate-700' }}">
                    Patients
                </a>
                <a href="{{ url('/reports') }}"
                   class="block px-4 py-2 rounded-lg transition-all
                          {{ request()->is('reports*')
                             ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-200'
                             : 'hover:bg-slate-100 text-slate-700' }}">
                    Reports
                </a>
                <a href="{{ url('/settings') }}"
                   class="block px-4 py-2 rounded-lg transition-all
                          {{ request()->is('settings*')
                             ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-200'
                             : 'hover:bg-slate-100 text-slate-700' }}">
                    Settings
                </a>
            </nav>
=======
                <a href="{{ route('dashboard') }}" class="text-xl font-bold text-indigo-700">MediPortal</a>
            </div>
            <nav class="p-4 space-y-2 text-sm font-semibold text-slate-700">
    <a href="{{ route('dashboard') }}"
       class="block px-4 py-2 rounded-lg transition-all
              {{ request()->routeIs('dashboard') 
                 ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-200' 
                 : 'hover:bg-slate-100 text-slate-700' }}">
        Dashboard
    </a>
    <a href="{{ route('consultations.index') }}"
       class="block px-4 py-2 rounded-lg transition-all
              {{ request()->routeIs('consultations.*') 
                 ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-200' 
                 : 'hover:bg-slate-100 text-slate-700' }}">
        Consultations
    </a>
    <a href="{{ route('patients.index') }}"
       class="block px-4 py-2 rounded-lg transition-all
              {{ request()->routeIs('patients.*') 
                 ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-200' 
                 : 'hover:bg-slate-100 text-slate-700' }}">
        Patients
    </a>
    <a href="{{ route('reports') }}"
       class="block px-4 py-2 rounded-lg transition-all
              {{ request()->routeIs('reports') 
                 ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-200' 
                 : 'hover:bg-slate-100 text-slate-700' }}">
        Reports
    </a>
  
</nav>
>>>>>>> origin/master
        </aside>

        <main class="flex-1 p-6 lg:p-8">
            @yield('content')
        </main>
    </div>
<<<<<<< HEAD
</body>
=======
        @stack('scripts')
</body>

<footer class="max-w-7xl mx-auto py-12 px-4 text-center">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em]">© {{ date('Y') }} MediPortal Clinical Systems</p>
    </footer>
>>>>>>> origin/master
</html>
