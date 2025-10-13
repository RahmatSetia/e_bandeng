<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $table = 'products'; // Nama tabel di database
    protected $fillable = ['name', 'description', 'price', 'image', 'category', 'stock']; // Kolom yang dapat diisi

    public function orderItems() {
        return $this->hasMany(OrderItems::class, 'product_id', 'id');
    }
}
