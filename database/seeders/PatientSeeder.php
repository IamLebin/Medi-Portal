<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Patient::create([
            'name' => 'Sarah Johnson (DB EXP)',
            'ic_number' => '900515-14-5566',
            'patient_id' => '#PX-1001',
            'phonenumber' => '012-3456789',
            'gender' => 'Female',
            'dob' => '1990-05-15',
            'allergies' => 'Penicillin'
        ]);

        \App\Models\Patient::create([
            'name' => 'John Doe (DB EXP)',
            'ic_number' => '850815-14-5566',
            'patient_id' => '#PX-1002',
            'phonenumber' => '012-3456789',
            'gender' => 'Male',
            'dob' => '1990-05-15',
            'allergies' => 'Penicillin'
        ]);
    }
}
