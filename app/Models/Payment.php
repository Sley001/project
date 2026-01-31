<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_no',
        'patient_id',
        'appointment_id',
        'payment_date',
        'subtotal',
        'discount_type',
        'discount_value',
        'tax_percent',
        'tax_amount',
        'total_amount',
        'amount_paid',
        'change_amount',
        'balance_due',
        'payment_method',
        'status',
        'note',
        'created_by'
    ];

    protected $casts = [
        'payment_date' => 'datetime',
    ];

    // Payment -> Patient
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Payment -> Appointment
    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    // Payment -> Items
    public function items()
    {
        return $this->hasMany(PaymentItem::class);
    }
}
