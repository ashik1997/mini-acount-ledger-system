<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pre-populate two default accounts
        Account::firstOrCreate(['name' => 'Cash'], ['balance' => 0.00]);
        Account::firstOrCreate(['name' => 'Bank'], ['balance' => 0.00]);
    }
}
