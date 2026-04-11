<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    /** @use HasFactory<\Database\Factories\ExpenseFactory> */
    use HasFactory;

    protected $fillable = [
        'account_id',
        'category_id',
        'currency',
        'amount',
        'ref_currency_amount',
        'type',
        'payment_type',
        'note',
        'date',
        'transfer',
        'payee',
    ];

    protected $casts = [
        'date' => 'datetime',
        'amount' => 'decimal:2',
        'ref_currency_amount' => 'decimal:2',
        'transfer' => 'boolean',
    ];

    public function accountRelation()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function categoryRelation()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function userLabels()
    {
        return $this->belongsToMany(Label::class, 'expense_label');
    }

    public function scopeMonthly($query, $month)
    {
        return $query->whereMonth('date', $month);
    }

    public function scopeYearly($query, $year)
    {
        return $query->whereYear('date', $year);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeInDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    public function scopeByCategory($query, $categoryName)
    {
        return $query->whereHas('categoryRelation', function ($q) use ($categoryName) {
            $q->where('name', $categoryName);
        });
    }

    public function scopeByAccount($query, $accountName)
    {
        return $query->whereHas('accountRelation', function ($q) use ($accountName) {
            $q->where('name', $accountName);
        });
    }

    public function scopeSearch($query, $searchTerm)
    {
        return $query->where('note', 'like', '%' . $searchTerm . '%');
    }

    /**
     * Get the formatted amount with currency
     */
    public function getFormattedAmountAttribute()
    {
        return number_format($this->amount, 2) . ' ' . strtoupper($this->currency);
    }

    /**
     * Get the account name
     */
    public function getAccountNameAttribute()
    {
        return $this->accountRelation?->name;
    }

    /**
     * Get the category name
     */
    public function getCategoryNameAttribute()
    {
        return $this->categoryRelation?->name;
    }
}
