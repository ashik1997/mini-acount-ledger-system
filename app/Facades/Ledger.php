<?php

namespace App\Facades;

use App\Models\Transaction;
use Illuminate\Support\Facades\Facade;

/**
 * @method static Transaction addTransaction(int $accountId, string $type, float $amount, ?string $note = null)
 * @see \App\Services\LedgerService
 */
class Ledger extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        // This links the Facade to the LedgerService for core logic,
        // though we define the specific addTransaction helper here.
        return 'ledger';
    }

    /**
     * Simplified method to create a transaction.
     * The TransactionObserver will automatically handle the balance update.
     * * @param int $accountId
     * @param string $type Must be 'debit' or 'credit'.
     * @param float $amount
     * @param string|null $note
     * @return Transaction
     */
    public static function addTransaction(int $accountId, string $type, float $amount, ?string $note = null): Transaction
    {
        return Transaction::create([
            'account_id' => $accountId,
            'type' => $type,
            'amount' => $amount,
            'note' => $note,
        ]);
    }
}
