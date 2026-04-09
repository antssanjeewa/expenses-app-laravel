<?php

namespace database\seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        Account::create(['name' => 'Cash', 'type' => 'Cash', 'color' => '#10b981', 'balance' => 0]);
        Account::create(['name' => 'Savings Account', 'type' => 'Bank', 'color' => '#6366f1', 'balance' => 50000]);
        Account::create(['name' => 'Credit Card', 'type' => 'Credit Card', 'color' => '#ef4444', 'balance' => -1000]);
    }
}
