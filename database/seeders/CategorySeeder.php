<?php

namespace database\seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Food & Drinks', 'type' => 'Expense', 'color' => '#f59e0b', 'icon' => 'Utensils'],
            ['name' => 'Transport', 'type' => 'Expense', 'color' => '#6366f1', 'icon' => 'Car'],
            ['name' => 'Shopping', 'type' => 'Expense', 'color' => '#ec4899', 'icon' => 'ShoppingBag'],
            ['name' => 'Rent', 'type' => 'Expense', 'color' => '#8b5cf6', 'icon' => 'Home'],
            ['name' => 'Utilities', 'type' => 'Expense', 'color' => '#22d3ee', 'icon' => 'Zap'],
            ['name' => 'Salary', 'type' => 'Income', 'color' => '#10b981', 'icon' => 'Wallet'],
            ['name' => 'Investment', 'type' => 'Income', 'color' => '#ef4444', 'icon' => 'TrendingUp'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
