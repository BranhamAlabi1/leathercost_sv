<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('overhead_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('overhead_expense_id')->constrained('overhead_expenses')->cascadeOnDelete();
            $table->string('allocation_method', 30);
            $table->decimal('allocation_value', 14, 6)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->index('overhead_expense_id');
        });

        DB::statement("ALTER TABLE overhead_rules ADD CONSTRAINT overhead_rules_allocation_method_check CHECK (allocation_method IN ('per_unit', 'labor_time', 'material_cost_percentage', 'production_cost_percentage', 'per_batch', 'fixed_amount'))");
        DB::statement('ALTER TABLE overhead_rules ADD CONSTRAINT overhead_rules_allocation_value_check CHECK (allocation_value >= 0)');
        DB::statement('CREATE UNIQUE INDEX overhead_rules_one_active_per_expense ON overhead_rules (overhead_expense_id) WHERE is_active');
    }

    public function down(): void
    {
        Schema::dropIfExists('overhead_rules');
    }
};
