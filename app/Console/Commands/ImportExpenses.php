<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\Expense;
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
                $data = array_combine($header, $row);

                Expense::updateOrCreate(
                    [
                        'date' => Carbon::parse($data['date']),
                        'note' => $data['note'],
                        'amount' => $data['amount'],
                    ],
                    [
                        'account' => $data['account'],
                        'category' => $data['category'],
                        'currency' => $data['currency'],
                        'ref_currency_amount' => $data['ref_currency_amount'],
                        'type' => $data['type'],
                        'payment_type' => $data['payment_type'],
                        'transfer' => filter_var($data['transfer'] ?? false, FILTER_VALIDATE_BOOLEAN),
                        'payee' => $data['payee'] ?? null,
                        'labels' => $data['labels'] ?? null,
                    ]
                );
                $count++;
            }
            fclose($handle);
            $this->info("Successfully imported {$count} records from {$path}");
        }
    }
}
