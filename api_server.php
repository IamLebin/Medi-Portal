<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Simple router
$request_uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

// Mock data
$consultations = [
    [
        'id' => 1,
        'patient_name' => 'Sarah Johnson',
        'status' => 'completed',
        'date' => '2024-01-15',
        'time' => '09:00',
        'duration' => '30 min',
        'notes' => 'Regular checkup - patient reports feeling well',
        'diagnosis' => 'Healthy',
        'treatment' => 'Continue current medication'
    ],
    [
        'id' => 2,
        'patient_name' => 'Michael Chen',
        'status' => 'in_progress',
        'date' => '2024-01-15',
        'time' => '10:30',
        'duration' => '45 min',
        'notes' => 'Follow-up consultation for hypertension',
        'diagnosis' => 'Hypertension - controlled',
        'treatment' => 'Adjust medication dosage'
    ],
    [
        'id' => 3,
        'patient_name' => 'Emma Davis',
        'status' => 'scheduled',
        'date' => '2024-01-16',
        'time' => '14:00',
        'duration' => '30 min',
        'notes' => 'Initial consultation - new patient',
        'diagnosis' => '',
        'treatment' => ''
    ],
    [
        'id' => 4,
        'patient_name' => 'James Wilson',
        'status' => 'scheduled',
        'date' => '2024-01-16',
        'time' => '15:30',
        'duration' => '30 min',
        'notes' => 'Annual physical examination',
        'diagnosis' => '',
        'treatment' => ''
    ]
];

$patients = [
    [
        'id' => 1,
        'name' => 'Sarah Johnson',
        'age' => 34,
        'gender' => 'Female',
        'phone' => '+1 (555) 123-4567',
        'email' => 'sarah.johnson@email.com',
        'address' => '123 Main St, Anytown, USA',
        'medical_history' => 'Hypertension, Diabetes Type 2',
        'allergies' => 'Penicillin',
        'last_visit' => '2024-01-15'
    ],
    [
        'id' => 2,
        'name' => 'Michael Chen',
        'age' => 45,
        'gender' => 'Male',
        'phone' => '+1 (555) 234-5678',
        'email' => 'michael.chen@email.com',
        'address' => '456 Oak Ave, Somewhere, USA',
        'medical_history' => 'Hypertension',
        'allergies' => 'None',
        'last_visit' => '2024-01-15'
    ],
    [
        'id' => 3,
        'name' => 'Emma Davis',
        'age' => 28,
        'gender' => 'Female',
        'phone' => '+1 (555) 345-6789',
        'email' => 'emma.davis@email.com',
        'address' => '789 Pine Rd, Elsewhere, USA',
        'medical_history' => 'None',
        'allergies' => 'Shellfish',
        'last_visit' => '2024-01-10'
    ]
];

// Route handling
if (strpos($request_uri, '/api/consultations') === 0) {
    if ($method === 'GET') {
        echo json_encode($consultations);
    } elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $newConsultation = [
            'id' => count($consultations) + 1,
            'patient_name' => $input['patient_name'] ?? 'New Patient',
            'status' => $input['status'] ?? 'scheduled',
            'date' => $input['date'] ?? date('Y-m-d'),
            'time' => $input['time'] ?? '09:00',
            'duration' => $input['duration'] ?? '30 min',
            'notes' => $input['notes'] ?? '',
            'diagnosis' => $input['diagnosis'] ?? '',
            'treatment' => $input['treatment'] ?? ''
        ];
        $consultations[] = $newConsultation;
        echo json_encode($newConsultation);
    }
} elseif (strpos($request_uri, '/api/patients') === 0) {
    if ($method === 'GET') {
        echo json_encode($patients);
    } elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $newPatient = [
            'id' => count($patients) + 1,
            'name' => $input['name'] ?? 'New Patient',
            'age' => $input['age'] ?? 30,
            'gender' => $input['gender'] ?? 'Not specified',
            'phone' => $input['phone'] ?? '',
            'email' => $input['email'] ?? '',
            'address' => $input['address'] ?? '',
            'medical_history' => $input['medical_history'] ?? '',
            'allergies' => $input['allergies'] ?? 'None',
            'last_visit' => date('Y-m-d')
        ];
        $patients[] = $newPatient;
        echo json_encode($newPatient);
    }
} elseif ($request_uri === '/' || $request_uri === '/app' || strpos($request_uri, '/app/') === 0) {
    // Serve the React app HTML directly
    header('Content-Type: text/html');
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="test-token">

    <title>MediPortal - Clinical Assistant</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        slate: {
                            50: \'#f8fafc\',
                            100: \'#f1f5f9\',
                            200: \'#e2e8f0\',
                            300: \'#cbd5e1\',
                            400: \'#94a3b8\',
                            500: \'#64748b\',
                            600: \'#475569\',
                            700: \'#334155\',
                            800: \'#1e293b\',
                            900: \'#0f172a\',
                        },
                        indigo: {
                            50: \'#eef2ff\',
                            100: \'#e0e7ff\',
                            200: \'#c7d2fe\',
                            300: \'#a5b4fc\',
                            400: \'#818cf8\',
                            500: \'#6366f1\',
                            600: \'#4f46e5\',
                            700: \'#4338ca\',
                            800: \'#3730a3\',
                            900: \'#312e81\',
                        },
                        emerald: {
                            50: \'#ecfdf5\',
                            100: \'#d1fae5\',
                            200: \'#a7f3d0\',
                            300: \'#6ee7b7\',
                            400: \'#34d399\',
                            500: \'#10b981\',
                            600: \'#059669\',
                            700: \'#047857\',
                            800: \'#065f46\',
                            900: \'#064e3b\',
                        },
                        red: {
                            50: \'#fef2f2\',
                            100: \'#fee2e2\',
                            200: \'#fecaca\',
                            300: \'#fca5a5\',
                            400: \'#f87171\',
                            500: \'#ef4444\',
                            600: \'#dc2626\',
                            700: \'#b91c1c\',
                            800: \'#991b1b\',
                            900: \'#7f1d1d\',
                        },
                    },
                },
            },
        }
    </script>

    <style>
        body { font-family: \'Inter\', sans-serif; }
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
                        <p class="text-xs text-slate-400">API Status: <span id="api-status">Checking...</span></p>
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
        // Check API status
        fetch(\'/api/consultations\')
            .then(response => response.json())
            .then(data => {
                document.getElementById(\'api-status\').textContent = \'Connected (\' + data.length + \' consultations)\';
                document.getElementById(\'api-status\').className = \'text-green-600\';
            })
            .catch(error => {
                document.getElementById(\'api-status\').textContent = \'Connection failed\';
                document.getElementById(\'api-status\').className = \'text-red-600\';
            });

        // Simple loading message while we set up the build process
        const root = ReactDOM.createRoot(document.getElementById(\'root\'));
        root.render(
            React.createElement(\'div\', {className: \'min-h-screen bg-slate-50 flex\'},
                React.createElement(\'div\', {className: \'flex-1 flex items-center justify-center\'},
                    React.createElement(\'div\', {className: \'text-center\'},
                        React.createElement(\'h1\', {className: \'text-4xl font-bold text-slate-900 mb-4\'}, \'MediPortal\'),
                        React.createElement(\'p\', {className: \'text-slate-600 mb-8\'}, \'Clinical Assistant System\'),
                        React.createElement(\'div\', {className: \'space-y-4\'},
                            React.createElement(\'p\', {className: \'text-sm text-slate-500\'}, \'React integration in progress...\'),
                            React.createElement(\'p\', {className: \'text-xs text-slate-400\'}, \'API endpoints are ready at /api/consultations and /api/patients\'),
                            React.createElement(\'div\', {className: \'animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600 mx-auto\'})
                        )
                    )
                )
            )
        );
    </script>
</body>
</html>';
}
} else {
    // 404 for unknown routes
    http_response_code(404);
    echo json_encode(['error' => 'Endpoint not found']);
}

?>