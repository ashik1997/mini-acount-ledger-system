<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    // Define fillable fields
    protected $fillable = ['account_id', 'type', 'amount', 'note'];

    // Cast amount to float
    protected $casts = [
        'amount' => 'float',
    ];

    /**
     * Get the account that owns the transaction.
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
