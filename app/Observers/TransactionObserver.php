<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Services\LedgerService;

/**
 * Observer to automatically trigger balance update upon transaction creation.
 */
class TransactionObserver
{
    protected LedgerService $ledgerService;

    public function __construct(LedgerService $ledgerService)
    {
        // Dependency injection of the Service Class (Functional Spec 2)
        $this->ledgerService = $ledgerService;
    }

    /**
     * Handle the Transaction "created" event (Functional Spec 1).
     */
    public function created(Transaction $transaction): void
    {
        // Call the dedicated Ledger Service to apply the transaction's effect
        $this->ledgerService->updateBalance($transaction);
    }
}
