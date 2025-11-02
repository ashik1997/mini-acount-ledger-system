<?php

use App\Http\Controllers\LedgerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// GET /ledger/report/{account_id} - Uses Route Model Binding
Route::get('/ledger/report/{account}', [LedgerController::class, 'report']);

// Example usage of the Facade
// Route::get('/test-transaction', function () {
//     $cash = \App\Models\Account::where('name', 'Cash')->first();
//     // Facade: Ledger::addTransaction($accountId, $type, $amount, $note);
//     \App\Facades\Ledger::addTransaction($cash->id, 'debit', 1000.00, 'Starting Capital');
//     return response()->json(['message' => 'Transaction added via Facade!']);
// });
