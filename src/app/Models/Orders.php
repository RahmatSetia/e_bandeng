<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    protected $table = 'orders';
    protected $fillable = ['user_id', 'order_date', 'cost_delivery', 'subtotal_products', 'total_price', 'status', 'payment_method', 'payment_status', 'shipping_address_id', 'notes'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItems::class, 'order_id', 'id');
    }

    public function payment(){
        return $this->hasOne(Payment::class, 'order_id', 'id');
    }
}
