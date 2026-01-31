<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaymentItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_id',
        'service_id',
        'item_name',
        'qty',
        'unit_price',
        'line_total'
    ];

    // Item -> Payment
    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    // Item -> Service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
