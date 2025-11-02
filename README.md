# Laravel Ledger Service Submission

This repository contains a simple, yet robust, implementation of a financial ledger service in Laravel, designed to update an account balance **atomically**.

## Core Concepts

The key to this implementation is ensuring **data integrity** in a concurrent environment (preventing race conditions). This is achieved by:

1.  **Database Transaction (`DB::transaction`):** Ensures all operations within the function are treated as a single unit. If any part fails, the entire transaction is rolled back.
2.  **Row Locking (`Account::lockForUpdate()`):** Locks the specific `account` row that is being updated, preventing other simultaneous processes from reading the old balance before the update is complete.
3.  **Atomic Updates (`$account->increment()` / `$account->decrement()`):** These Eloquent methods execute a direct SQL query (e.g., `UPDATE accounts SET balance = balance + 500.00`), which is an **atomic** operation handled at the database engine level, eliminating the risk of a race condition between a `SELECT` and `UPDATE` pair.

## Files Included

| File Path | Description |
| :--- | :--- |
| `app/Services/LedgerService.php` | **The core refactored service logic** using atomic `increment()`/`decrement()`. |
| `database/migrations/*_create_accounts_table.php` | Creates the `accounts` table with a `decimal` balance column. |
| `database/migrations/*_create_transactions_table.php` | Creates the `transactions` table with a foreign key to `accounts`. |
| `database/seeders/AccountSeeder.php` | **Seeds the `accounts` table with initial data, providing a starting point for testing the ledger service.** ||
| `database/seeders/LedgerTestSeeder.php` | A runnable seeder that instantiates and tests the `LedgerService` with multiple debit/credit transactions, confirming the balance is correct. |

## Installation and Testing

1.  **Clone the repository/Unzip the file.**
2.  **Run migrations:** `php artisan migrate`
3.  **Run the seeder to test the logic:** `php artisan db:seed`
4.  **Testing URLs:** You can access the ledger report for specific accounts using the following URLs:
    - `/ledger/report/1`
    - `/ledger/report/2`


The seeder output will confirm that the final database balance matches the calculated expected balance.
