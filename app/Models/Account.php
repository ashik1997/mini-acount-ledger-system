<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    // Define fillable fields
    protected $fillable = ['name', 'balance'];

    // Cast balance to float
    protected $casts = [
        'balance' => 'float',
    ];

    /**
     * Get the transactions for the account.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
