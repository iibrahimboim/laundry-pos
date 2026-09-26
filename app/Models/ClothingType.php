<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClothingType extends Model
{
    protected $fillable = ['name', 'price'];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
