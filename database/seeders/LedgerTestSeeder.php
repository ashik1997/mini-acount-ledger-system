<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Transaction;
use App\Services\LedgerService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LedgerTestSeeder extends Seeder
{
    /**
     * Run the database seeds and test the LedgerService.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $ledgerService = app(LedgerService::class);

            // 1. Retrieve the Bank and Cash accounts
            $bankAccount = Account::where('name', 'Bank')->first();
            $cashAccount = Account::where('name', 'Cash')->first();

            if (!$bankAccount || !$cashAccount) {
                $this->command->error('Bank or Cash account not found. Please run AccountSeeder first.');
                return;
            }

            $this->command->info('--- Ledger Service Test Setup Complete ---');
            $this->command->info("Testing transactions on Accounts: Bank (#{$bankAccount->id}) and Cash (#{$cashAccount->id})");

            // 2. Define test transactions for both accounts
            $transactionsByAccount = [
                'Bank' => [
                    // Debit: Initial Deposit (Expected: 0.00 + 1500.00 = 1500.00)
                    ['amount' => 1500.00, 'type' => 'debit', 'note' => 'Salary Deposit'],
                    // Credit: Rent Payment (Expected: 1500.00 - 800.50 = 699.50)
                    ['amount' => 800.50, 'type' => 'credit', 'note' => 'Monthly Rent'],
                    // Debit: Bonus Payment (Expected: 699.50 + 100.00 = 799.50)
                    ['amount' => 100.00, 'type' => 'debit', 'note' => 'Performance Bonus'],
                    // Credit: Coffee (Expected: 799.50 - 5.00 = 794.50)
                    ['amount' => 5.00, 'type' => 'credit', 'note' => 'Morning Coffee'],
                ],
                'Cash' => [
                    // Debit: Cash Received (Expected: 0.00 + 300.00 = 300.00)
                    ['amount' => 300.00, 'type' => 'debit', 'note' => 'Petty Cash Top-up'],
                    // Credit: Office Supplies (Expected: 300.00 - 120.00 = 180.00)
                    ['amount' => 120.00, 'type' => 'credit', 'note' => 'Office Supplies'],
                    // Credit: Lunch Expense (Expected: 180.00 - 25.50 = 154.50)
                    ['amount' => 25.50, 'type' => 'credit', 'note' => 'Team Lunch'],
                ],
            ];

            // 3. Process transactions for each account
            foreach ($transactionsByAccount as $accountName => $transactions) {
                $account = $accountName === 'Bank' ? $bankAccount : $cashAccount;
                $expectedBalance = 0.00;

                $this->command->info("\n--- Processing {$accountName} Account (#{$account->id}) ---");

                foreach ($transactions as $data) {
                    // Create transaction record
                    $transaction = Transaction::create([
                        'account_id' => $account->id,
                        'amount' => $data['amount'],
                        'type' => $data['type'],
                        'note' => $data['note'],
                    ]);

                    try {
                        // Update ledger balance via service
                        $updatedAccount = $ledgerService->updateBalance($transaction);

                        // Calculate expected balance manually
                        $adjustment = $data['type'] === 'debit'
                            ? $data['amount']
                            : -$data['amount'];
                        $expectedBalance += $adjustment;

                        $this->command->line(sprintf(
                            "Processed: %-6s %.2f | DB Balance: %.2f | Expected: %.2f",
                            strtoupper($data['type']),
                            $data['amount'],
                            $updatedAccount->balance,
                            $expectedBalance
                        ));
                    } catch (InvalidArgumentException $e) {
                        $this->command->error("Failed to process transaction: {$e->getMessage()}");
                    }
                }

                // 4. Final Verification per account
                $finalAccount = $account->fresh();
                $this->command->info("✅ Final Balance for {$accountName}: DB = {$finalAccount->balance}, Expected = {$expectedBalance}");
            }

            $this->command->info("\n--- Ledger Service Test Complete ---");
        });
    }
}
