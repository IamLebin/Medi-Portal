<?php

namespace Database\Seeders;

use App\Models\Consultation;
use Illuminate\Database\Seeder;

class ConsultationSeeder extends Seeder
{
    public function run()
    {
        $consultations = [
            [
                'id' => 1,
                'patient_id' => 1,
                'raw_transcript' => 'Doctor: Good morning Sarah, how are you feeling today? Patient: I am doing well overall but still get mild fatigue.',
                'subjective' => 'Patient reports mild fatigue with otherwise stable condition.',
                'objective' => 'BP 120/80, HR 72, Temp 36.7. General appearance healthy.',
                'assessment' => 'Patient is stable and in good health.',
                'plan' => 'Continue current medication and routine monitoring.',
                'doctor_notes' => 'Regular checkup completed. No acute concerns noted.',
                'chief_complaint' => 'Regular checkup',
                'symptoms' => 'Fatigue',
                'blood_pressure' => '120/80',
                'heart_rate' => '72',
                'temperature' => '36.7',
                'status' => 'completed',
                'duration' => '30 min',
                'consultation_date' => '2026-03-14 09:00:00',
            ],
            [
                'id' => 2,
                'patient_id' => 2,
                'raw_transcript' => 'Patient reports intermittent BP spikes and dizziness during the last week.',
                'subjective' => 'Patient reports dizziness and elevated home BP readings.',
                'objective' => 'BP 142/88, HR 78, Temp 36.9.',
                'assessment' => 'Hypertension requiring dosage adjustment.',
                'plan' => 'Adjust medication dosage and maintain BP log.',
                'doctor_notes' => 'Follow-up for hypertension. Medication changes discussed.',
                'chief_complaint' => 'BP spikes',
                'symptoms' => 'Dizziness, mild headache',
                'blood_pressure' => '142/88',
                'heart_rate' => '78',
                'temperature' => '36.9',
                'status' => 'Ready for Review',
                'duration' => '45 min',
                'consultation_date' => '2026-03-14 10:30:00',
            ],
            [
                'id' => 3,
                'patient_id' => 3,
                'raw_transcript' => 'Patient describes shortness of breath and persistent cough that worsens with allergens.',
                'subjective' => 'Shortness of breath and cough reported.',
                'objective' => 'BP 126/82, HR 82, Temp 37.2.',
                'assessment' => 'Respiratory symptoms likely allergy-triggered asthma flare.',
                'plan' => 'Monitor symptoms, continue inhaler, follow up in one month.',
                'doctor_notes' => 'Respiratory symptoms reviewed. Improvement noted after inhaler use.',
                'chief_complaint' => 'Shortness of breath',
                'symptoms' => 'Shortness of breath, Cough',
                'blood_pressure' => '126/82',
                'heart_rate' => '82',
                'temperature' => '37.2',
                'status' => 'Urgent',
                'duration' => '35 min',
                'consultation_date' => '2026-03-13 14:00:00',
            ],
            [
                'id' => 4,
                'patient_id' => 4,
                'raw_transcript' => 'Patient attended diabetes follow-up. No severe symptoms today.',
                'subjective' => 'No new severe symptoms reported.',
                'objective' => 'Vitals stable. General review completed.',
                'assessment' => 'Stable follow-up visit.',
                'plan' => 'Continue monitoring diet and glucose logs.',
                'doctor_notes' => 'Diabetes follow-up completed. Continue current regimen.',
                'chief_complaint' => 'Diabetes follow-up',
                'symptoms' => 'None',
                'blood_pressure' => '118/76',
                'heart_rate' => '70',
                'temperature' => '36.6',
                'status' => 'scheduled',
                'duration' => '30 min',
                'consultation_date' => '2026-03-15 11:00:00',
            ],
        ];

        foreach ($consultations as $consultation) {
            Consultation::updateOrCreate(
                ['id' => $consultation['id']],
                $consultation
            );
        }
    }
}