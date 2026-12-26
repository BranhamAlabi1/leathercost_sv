<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('material_categories')->nullOnDelete();
            $table->string('name', 180);
            $table->string('sku', 80)->nullable()->unique();
            $table->text('description')->nullable();
            $table->string('unit_dimension', 20);
            $table->unsignedBigInteger('purchase_unit_id');
            $table->unsignedBigInteger('usage_unit_id');
            $table->decimal('usage_per_purchase_unit', 20, 10)->default(1);
            $table->decimal('current_unit_cost', 14, 4)->default(0);
            $table->string('waste_method', 20)->default('percentage');
            $table->decimal('default_waste_percentage', 8, 4)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->unique(['id', 'unit_dimension'], 'materials_id_dimension_unique');
            $table->foreign(['purchase_unit_id', 'unit_dimension'], 'materials_purchase_unit_dimension_foreign')
                ->references(['id', 'dimension'])->on('units_of_measure')->restrictOnDelete();
            $table->foreign(['usage_unit_id', 'unit_dimension'], 'materials_usage_unit_dimension_foreign')
                ->references(['id', 'dimension'])->on('units_of_measure')->restrictOnDelete();
            $table->index('is_active');
        });

        DB::statement('ALTER TABLE materials ADD CONSTRAINT materials_usage_per_purchase_unit_check CHECK (usage_per_purchase_unit > 0)');
        DB::statement('ALTER TABLE materials ADD CONSTRAINT materials_current_unit_cost_check CHECK (current_unit_cost >= 0)');
        DB::statement("ALTER TABLE materials ADD CONSTRAINT materials_waste_method_check CHECK (waste_method IN ('percentage', 'fixed', 'both', 'none'))");
        DB::statement('ALTER TABLE materials ADD CONSTRAINT materials_default_waste_percentage_check CHECK (default_waste_percentage >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
