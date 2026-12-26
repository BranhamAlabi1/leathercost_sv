<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipe_operations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_version_id')->constrained('recipe_versions')->cascadeOnDelete();
            $table->foreignId('operation_id')->constrained('manufacturing_operations')->restrictOnDelete();
            $table->foreignId('labor_rate_id')->nullable()->constrained('labor_rates')->nullOnDelete();
            $table->decimal('duration_minutes', 12, 3)->default(0);
            $table->decimal('quantity', 14, 4)->default(1);
            $table->decimal('direct_cost', 14, 4)->default(0);
            $table->integer('sort_order')->default(0);
            $table->text('notes')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->index('recipe_version_id');
            $table->index('operation_id');
            $table->index('labor_rate_id');
        });

        DB::statement('ALTER TABLE recipe_operations ADD CONSTRAINT recipe_operations_duration_check CHECK (duration_minutes >= 0)');
        DB::statement('ALTER TABLE recipe_operations ADD CONSTRAINT recipe_operations_quantity_check CHECK (quantity > 0)');
        DB::statement('ALTER TABLE recipe_operations ADD CONSTRAINT recipe_operations_direct_cost_check CHECK (direct_cost >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_operations');
    }
};
