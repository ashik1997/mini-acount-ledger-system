# Mini Accounting Ledger System

A simplified accounting module using Laravel's Service Layer and Observer patterns for managing financial transactions and account balances.

## Core Features
- Automatic balance updates on transactions
- Balance logic in LedgerService class
- Default Cash/Bank account seeding
- Custom Ledger Facade
- Transaction reporting endpoint
- Bonus tasks implemented

## Setup

1. Configure database in `.env`
2. Run migrations and seeders:
```bash
php artisan migrate --seed
```

## Key Files
- `app/Services/LedgerService.php`: Core logic
- `app/Facades/LedgerFacade.php`: Service interface
- `app/Observers/TransactionObserver.php`: Transaction events
- `database/migrations/*`: Schema definitions
- `database/seeders/*`: Test data
- `app/Http/Controllers/LedgerController.php`: Handles transaction reporting and ledger display

## Testing
1. Clone repository
2. Run migrations
3. Access reports at:
    - `/ledger/report/1`
    - `/ledger/report/2`
