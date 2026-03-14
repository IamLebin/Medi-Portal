<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MediPortal - Clinical Assistant</title>
    @if (file_exists(public_path('mix-manifest.json')))
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    @endif
</head>
<body class="antialiased">
    <div id="root">
        <div style="min-height: 100vh; display: grid; place-items: center; font-family: system-ui, sans-serif; color: #0f172a; background: #f8fafc;">
            <div style="text-align: center;">
                <h1 style="margin: 0 0 0.75rem; font-size: 2.25rem; font-weight: 700;">MediPortal</h1>
                <p style="margin: 0 0 1.5rem; color: #475569;">Clinical Assistant System</p>
                @if (! file_exists(public_path('mix-manifest.json')))
                    <p style="margin: 0; color: #64748b;">Frontend assets are not built yet. Run <strong>npm install</strong> and <strong>npm run development</strong>.</p>
                @endif
            </div>
        </div>
    </div>

    @if (file_exists(public_path('mix-manifest.json')))
        <script src="{{ mix('js/app.js') }}" defer></script>
    @endif
</body>
</html>