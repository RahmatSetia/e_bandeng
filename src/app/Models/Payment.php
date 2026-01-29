<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    // use HasFactory;

    protected $fillable = [
        'order_id',
        'transaction_id',
        'order_midtrans',
        'amount',
        'payment_type',
        'payment_method',
        'status',
        'snap_token',
        'midtrans_response',
        'paid_at',
        'expired_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'expired_at' => 'datetime',
        'midtrans_response' => 'array',
    ];

    // Relationship
    public function order()
    {
        return $this->belongsTo(Orders::class, 'order_id');
    }

    // Helper methods
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isSuccess()
    {
        return in_array($this->status, ['settlement', 'capture']);
    }

    public function isFailed()
    {
        return in_array($this->status, ['deny', 'cancel', 'expire', 'failure']);
    }
}
