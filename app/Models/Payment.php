<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'transaction_id',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'amount_paid',
        'change',
        'payment_method',
        'midtrans_payment_type',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount_paid' => 'decimal:2',
            'change' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
