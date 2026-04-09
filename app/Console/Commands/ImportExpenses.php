<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Expense;
use App\Models\Account;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

#[Signature('expenses:import {path*}')]
#[Description('Import expenses from CSV files')]
class ImportExpenses extends Command
{
    public function handle()
    {
        $paths = $this->argument('path');

        foreach ($paths as $path) {
            if (!File::exists($path)) {
                $this->error("File not found: {$path}");
                continue;
            }

            $this->info("Importing: {$path}");
            $handle = fopen($path, 'r');
            $header = fgetcsv($handle);

            $count = 0;
            while (($row = fgetcsv($handle)) !== false) {
                if (count($header) !== count($row)) {
                    continue;
                }
                
                $data = array_combine($header, $row);

                // Find or create account
                $account = Account::firstOrCreate(
                    ['name' => $data['account']],
                    ['type' => 'Cash', 'balance' => 0]
                );

                // Find or create category
                $category = Category::firstOrCreate(
                    ['name' => $data['category']],
                    ['type' => $data['type'], 'icon' => 'Tag']
                );

                $expense = Expense::updateOrCreate(
                    [
                        'date' => Carbon::parse($data['date']),
                        'note' => $data['note'],
                        'amount' => $data['amount'],
                    ],
                    [
                        'account_id' => $account->id,
                        'category_id' => $category->id,
                        'currency' => $data['currency'],
                        'ref_currency_amount' => $data['ref_currency_amount'],
                        'type' => $data['type'],
                        'payment_type' => $data['payment_type'],
                        'transfer' => filter_var($data['transfer'] ?? false, FILTER_VALIDATE_BOOLEAN),
                        'payee' => $data['payee'] ?? null,
                    ]
                );

                // Labels handling
                if ($data['labels'] ?? null) {
                    $labelNames = explode(',', $data['labels']);
                    $labelIds = [];
                    foreach ($labelNames as $labelName) {
                        $label = \App\Models\Label::firstOrCreate(['name' => trim($labelName)]);
                        $labelIds[] = $label->id;
                    }
                    $expense->userLabels()->sync($labelIds);
                }

                $count++;
            }
            fclose($handle);
            $this->info("Successfully imported {$count} records from {$path}");
        }
    }
}
