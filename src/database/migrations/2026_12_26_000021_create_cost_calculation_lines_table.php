<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cost_calculation_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cost_calculation_id')->constrained('cost_calculations')->cascadeOnDelete();
            $table->string('line_type', 20);
            $table->string('description', 220);
            $table->foreignId('source_material_id')->nullable()->constrained('materials')->nullOnDelete();
            $table->foreignId('source_operation_id')->nullable()->constrained('manufacturing_operations')->nullOnDelete();
            $table->decimal('quantity', 20, 6)->default(1);
            $table->foreignId('unit_id')->nullable()->constrained('units_of_measure')->nullOnDelete();
            $table->string('unit_label', 40);
            $table->decimal('unit_cost', 14, 4)->default(0);
            $table->decimal('total_cost', 14, 4)->default(0);
            $table->jsonb('details')->default(DB::raw("'{}'::jsonb"));
            $table->timestampTz('created_at')->useCurrent();

            $table->index('cost_calculation_id');
            $table->index('source_material_id');
            $table->index('source_operation_id');
            $table->index('unit_id');
        });

        DB::statement("ALTER TABLE cost_calculation_lines ADD CONSTRAINT cost_calculation_lines_line_type_check CHECK (line_type IN ('material', 'labor', 'overhead', 'other'))");
        DB::statement('ALTER TABLE cost_calculation_lines ADD CONSTRAINT cost_calculation_lines_quantity_check CHECK (quantity > 0)');
        DB::statement('ALTER TABLE cost_calculation_lines ADD CONSTRAINT cost_calculation_lines_costs_check CHECK (unit_cost >= 0 AND total_cost >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('cost_calculation_lines');
    }
};
