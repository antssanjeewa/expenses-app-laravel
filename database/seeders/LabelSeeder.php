<?php

namespace database\seeders;

use App\Models\Label;
use Illuminate\Database\Seeder;

class LabelSeeder extends Seeder
{
    public function run(): void
    {
        Label::create(['name' => 'Personal', 'color' => '#6366f1']);
        Label::create(['name' => 'Business', 'color' => '#f59e0b']);
        Label::create(['name' => 'Wife', 'color' => '#ec4899']);
    }
}
