<?php

<<<<<<< Updated upstream
// Check if this is an API request
$request_uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

if (strpos($request_uri, '/api/') === 0) {
    // Handle API requests with our simple server
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

    // Handle preflight requests
    if ($method == 'OPTIONS') {
        exit(0);
    }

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
    } else {
        // For non-API requests, fall through to Laravel
    }
    exit;
}

=======
>>>>>>> Stashed changes
// If not an API request, continue with normal Laravel bootstrap
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
|
| If the application is in maintenance / demo mode via the "down" command
| we will load this file so that any pre-rendered content can be shown
| instead of starting the framework, which could cause an exception.
|
*/

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| this application. We just need to utilize it! We'll simply require it
| into the script here so we don't need to manually load our classes.
|
*/

require __DIR__.'/../vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request using
| the application's HTTP kernel. Then, we will send the response back
| to this client's browser, allowing them to enjoy our application.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
