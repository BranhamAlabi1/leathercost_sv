<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipe_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_version_id')->constrained('recipe_versions')->cascadeOnDelete();
            $table->unsignedBigInteger('material_id');
            $table->string('unit_dimension', 20);
            $table->decimal('quantity', 20, 6);
            $table->unsignedBigInteger('unit_id');
            $table->decimal('waste_percentage', 8, 4)->default(0);
            $table->text('notes')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->foreign(['unit_id', 'unit_dimension'], 'recipe_components_unit_dimension_foreign')
                ->references(['id', 'dimension'])->on('units_of_measure')->restrictOnDelete();
            $table->foreign(['material_id', 'unit_dimension'], 'recipe_components_material_dimension_foreign')
                ->references(['id', 'unit_dimension'])->on('materials')->restrictOnDelete();
            $table->index('recipe_version_id');
            $table->index('material_id');
        });

        DB::statement('ALTER TABLE recipe_components ADD CONSTRAINT recipe_components_quantity_check CHECK (quantity > 0)');
        DB::statement('ALTER TABLE recipe_components ADD CONSTRAINT recipe_components_waste_percentage_check CHECK (waste_percentage >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_components');
    }
};
