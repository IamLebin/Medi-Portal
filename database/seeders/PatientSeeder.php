<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    public function run()
    {
        $patients = [
            [
                'id' => 1,
                'name' => 'Sarah Johnson',
                'ic_number' => '950315-10-1022',
                'patient_id' => 'PT-1001',
                'phonenumber' => '+1 (555) 234-5678',
                'gender' => 'Female',
                'dob' => '1995-03-15',
                'allergies' => 'Penicillin',
                'height' => '168 cm',
                'weight' => '63.5 kg',
                'blood_type' => 'A+',
                'last_visit' => '2026-03-14',
            ],
            [
                'id' => 2,
                'name' => 'Robert Miller',
                'ic_number' => '750822-10-5502',
                'patient_id' => 'PT-1002',
                'phonenumber' => '+1 (555) 901-2345',
                'gender' => 'Male',
                'dob' => '1975-08-22',
                'allergies' => 'None',
                'height' => '178 cm',
                'weight' => '81.6 kg',
                'blood_type' => 'O+',
                'last_visit' => '2026-03-13',
            ],
            [
                'id' => 3,
                'name' => 'Elena Rodriguez',
                'ic_number' => '881203-10-5503',
                'patient_id' => 'PT-1003',
                'phonenumber' => '+1 (555) 345-6789',
                'gender' => 'Female',
                'dob' => '1988-12-03',
                'allergies' => 'Sulfa drugs, Shellfish',
                'height' => '162 cm',
                'weight' => '56.7 kg',
                'blood_type' => 'B+',
                'last_visit' => '2026-03-12',
            ],
            [
                'id' => 4,
                'name' => 'Marcus Chen',
                'ic_number' => '920618-10-5504',
                'patient_id' => 'PT-1004',
                'phonenumber' => '+1 (555) 789-0123',
                'gender' => 'Male',
                'dob' => '1992-06-18',
                'allergies' => 'Penicillin',
                'height' => '173 cm',
                'weight' => '72.0 kg',
                'blood_type' => 'AB+',
                'last_visit' => '2026-03-11',
            ],
        ];

        foreach ($patients as $patient) {
            Patient::updateOrCreate(
                ['id' => $patient['id']],
                $patient
            );
        }
    }
}