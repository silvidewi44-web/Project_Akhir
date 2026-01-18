<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Mendaftarkan kolom yang boleh diisi
    protected $fillable = [
        'category_id',
        'name',
        'price',
        'selling_price',
        'stock',
        'description',
        'image',
        'discount_price',
    ];

    // Relasi: Produk "milik" satu Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Produk punya banyak Review
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
