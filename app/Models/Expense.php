<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    /** @use HasFactory<\Database\Factories\ExpenseFactory> */
    use HasFactory;

    protected $fillable = [
        'account',
        'category',
        'currency',
        'amount',
        'ref_currency_amount',
        'type',
        'payment_type',
        'note',
        'date',
        'transfer',
        'payee',
        'labels',
    ];

    protected $casts = [
        'date' => 'datetime',
        'amount' => 'decimal:2',
        'ref_currency_amount' => 'decimal:2',
        'transfer' => 'boolean',
    ];

    public function scopeMonthly($query, $month)
    {
        return $query->whereMonth('date', $month);
    }

    public function scopeYearly($query, $year)
    {
        return $query->whereYear('date', $year);
    }
}
