<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_time',
        'status',
        'reason',
        'created_by'
    ];

    // Appointment -> Patient
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Appointment -> Doctor (User)
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    // Appointment -> Payment
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
