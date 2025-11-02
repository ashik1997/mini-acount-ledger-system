<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller; // Use the base controller

class LedgerController extends Controller
{
    /**
     * Implements GET /ledger/report/{account_id}
     * Displays Total Debit, Total Credit, and Current Balance.
     *
     * @param Account $account Uses Route Model Binding to fetch the account.
     * @return JsonResponse
     */
    public function report(Account $account): JsonResponse
    {
        // Aggregate transactions to calculate total debit and credit
        $reportData = $account->transactions()
            ->selectRaw("SUM(CASE WHEN type = 'debit' THEN amount ELSE 0 END) as total_debit")
            ->selectRaw("SUM(CASE WHEN type = 'credit' THEN amount ELSE 0 END) as total_credit")
            ->first();

        // Prepare the report output
        $response = [
            'account_id' => $account->id,
            'account_name' => $account->name,
            'total_debit' => (float) $reportData->total_debit,
            'total_credit' => (float) $reportData->total_credit,
            // The balance is maintained in real-time by the LedgerService
            'current_balance' => (float) $account->balance,
        ];

        return response()->json($response);
    }
}
