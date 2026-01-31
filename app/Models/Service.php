<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'price',
        'is_active'
    ];

    // Service -> Payment Items
    public function paymentItems()
    {
        return $this->hasMany(PaymentItem::class);
    }
}
