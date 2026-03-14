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
</head>
<body>
    <div id="root">
        <div class="min-h-screen bg-slate-50 flex">
            <div class="flex-1 flex items-center justify-center">
                <div class="text-center">
                    <h1 class="text-4xl font-bold text-slate-900 mb-4">MediPortal</h1>
                    <p class="text-slate-600 mb-8">Clinical Assistant System</p>
                    <div class="space-y-4">
                        <p class="text-sm text-slate-500">Loading React Application...</p>
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600 mx-auto"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Load React from CDN for development -->
    <script crossorigin src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>

    <!-- Simple React app loader -->
    <script>
        // Simple loading message while we set up the build process
        const root = ReactDOM.createRoot(document.getElementById('root'));
        root.render(
            React.createElement('div', {className: 'min-h-screen bg-slate-50 flex'},
                React.createElement('div', {className: 'flex-1 flex items-center justify-center'},
                    React.createElement('div', {className: 'text-center'},
                        React.createElement('h1', {className: 'text-4xl font-bold text-slate-900 mb-4'}, 'MediPortal'),
                        React.createElement('p', {className: 'text-slate-600 mb-8'}, 'Clinical Assistant System'),
                        React.createElement('div', {className: 'space-y-4'},
                            React.createElement('p', {className: 'text-sm text-slate-500'}, 'React integration in progress...'),
                            React.createElement('p', {className: 'text-xs text-slate-400'}, 'API endpoints are ready at /api/consultations and /api/patients'),
                            React.createElement('div', {className: 'animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600 mx-auto'})
                        )
                    )
                )
            )
        );
    </script>
</body>
</html>