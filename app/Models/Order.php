<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total_amount',
        'address',
        'phone',
        'payment_method',
        'status',
        'payment_proof',
    ];

    // Relasi: Order milik 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Order punya banyak Item (Order Items)
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
