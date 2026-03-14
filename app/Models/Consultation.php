<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'raw_transcript',
        'subjective',
        'objective',
        'assessment',
        'plan',
        'doctor_notes',
        'chief_complaint',
        'symptoms',
        'blood_pressure',
        'heart_rate',
        'temperature',
        'status',
        'duration',
        'consultation_date',
    ];

    protected $casts = [
        'consultation_date' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
