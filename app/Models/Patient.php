<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'ic_number',
        'patient_id',
        'phonenumber',
        'gender',
        'dob',
        'allergies',
        'height',
        'weight',
        'blood_type',
        'last_visit',
    ];

    protected $casts = [
        'dob' => 'date',
        'last_visit' => 'date',
    ];

    protected $appends = [
        'contact',
    ];

    public function getContactAttribute(): ?string
    {
        return $this->phonenumber;
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }
}
