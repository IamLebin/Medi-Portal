<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Consultation;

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
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    // Map database column names to the frontend shape.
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
