<?php
namespace App\Services;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Encapsulates all business logic related to ledger management and balance updates.
 */
class LedgerService
{
    /**
     * Updates the corresponding account balance when a transaction is created.
     * * @param Transaction $transaction The transaction model instance.
     * @return Account The updated account model instance.
     * @throws InvalidArgumentException If the transaction type is invalid.
     */
    public function updateBalance(Transaction $transaction): Account
    {
        // Use a database transaction to ensure the balance update is atomic
        return DB::transaction(function () use ($transaction) {
            // Retrieve the account using a lock to prevent concurrent updates (race conditions)
            /** @var Account $account */
            $account = Account::lockForUpdate()->findOrFail($transaction->account_id);

            // Determine the balance adjustment based on accounting principles:
            // Debit (Dr) increases asset/expense/drawing accounts (standard for simple ledger)
            // Credit (Cr) decreases asset/expense/drawing accounts (standard for simple ledger)
            $adjustment = match ($transaction->type) {
                'debit' => $transaction->amount,  // Debit increases balance (money coming in)
                'credit' => -$transaction->amount, // Credit decreases balance (money going out)
                default => throw new InvalidArgumentException("Invalid transaction type: {$transaction->type}"),
            };

            // Update the balance and persist the change
            $account->balance += $adjustment;
            $account->save();

            // Return the account with the new balance
            return $account;
        });
    }
}
