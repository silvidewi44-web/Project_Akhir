<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'subtotal',
    ];

    // Relasi: OrderItem milik 1 Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi: OrderItem berisi 1 Produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
