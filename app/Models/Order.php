<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'shipping_method',
        'shipping_amount',
        'tax_amount',
        'total',
        'payment_method',
        'payment_status',
        'status',
        'shipping_address',
        'notes',
    ];

    /* ================= Relations ================= */

    // Order belongs to a user (nullable for guest orders)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Order has many order items
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
