<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'full_name',
        'gender',
        'dob',
        'phone',
        'address',
        'note'
    ];

    // Patient -> Appointments
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // Patient -> Payments
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
