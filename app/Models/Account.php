<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'type', 'balance'])]
class Account extends Model
{
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'account_id');
    }
}
