<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->nullable()->constrained('accounts')->onDelete('set null');
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->string('currency', 3);
            $table->decimal('amount', 15, 2);
            $table->decimal('ref_currency_amount', 15, 2);
            $table->string('type')->index(); // Expense or Income
            $table->string('payment_type');
            $table->text('note')->nullable();
            $table->dateTime('date')->index();
            $table->boolean('transfer')->default(false);
            $table->string('payee')->nullable();
            $table->timestamps();

            // Unique constraint to prevent duplicates
            $table->unique(['date', 'note', 'amount']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
