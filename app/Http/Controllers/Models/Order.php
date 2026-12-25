<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'pickup_method',
        'status',
        'subtotal',
        'total',
        'notes',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}