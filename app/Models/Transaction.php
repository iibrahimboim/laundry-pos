<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_number',
        'customer_id',
        'user_id',
        'weight',
        'price_per_kg',
        'laundry_cost',
        'clothing_cost',
        'grand_total',
        'status',
        'estimated_ready_at',
        'midtrans_order_id',
        'midtrans_snap_token',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'price_per_kg' => 'decimal:2',
            'laundry_cost' => 'decimal:2',
            'clothing_cost' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'estimated_ready_at' => 'datetime',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
