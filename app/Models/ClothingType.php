<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClothingType extends Model
{
    use SoftDeletes;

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
