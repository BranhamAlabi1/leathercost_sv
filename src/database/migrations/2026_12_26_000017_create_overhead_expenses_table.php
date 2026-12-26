<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('overhead_expenses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 180);
            $table->string('expense_type', 30);
            $table->decimal('amount', 14, 4);
            $table->char('currency', 3)->default('USD');
            $table->string('frequency', 20)->default('monthly');
            $table->date('effective_from')->default(DB::raw('CURRENT_DATE'));
            $table->date('effective_to')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->index('is_active');
        });

        DB::statement("ALTER TABLE overhead_expenses ADD CONSTRAINT overhead_expenses_expense_type_check CHECK (expense_type IN ('rent', 'utilities', 'maintenance', 'transport', 'machinery', 'supplies', 'other'))");
        DB::statement("ALTER TABLE overhead_expenses ADD CONSTRAINT overhead_expenses_frequency_check CHECK (frequency IN ('daily', 'weekly', 'monthly', 'yearly'))");
        DB::statement('ALTER TABLE overhead_expenses ADD CONSTRAINT overhead_expenses_amount_check CHECK (amount >= 0)');
        DB::statement('ALTER TABLE overhead_expenses ADD CONSTRAINT overhead_expenses_effective_dates_check CHECK (effective_to IS NULL OR effective_to >= effective_from)');
    }

    public function down(): void
    {
        Schema::dropIfExists('overhead_expenses');
    }
};
