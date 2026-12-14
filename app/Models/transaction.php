<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = ['no_nota', 'total_harga'];

    public function details(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }
}