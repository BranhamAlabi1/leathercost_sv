<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_price_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('material_id');
            $table->string('unit_dimension', 20);
            $table->unsignedBigInteger('purchase_unit_id');
            $table->decimal('purchase_price', 14, 4);
            $table->timestampTz('effective_at')->useCurrent();
            $table->text('notes')->nullable();
            $table->timestampTz('created_at')->useCurrent();

            $table->foreign(['material_id', 'unit_dimension'], 'material_price_history_material_dimension_foreign')
                ->references(['id', 'unit_dimension'])->on('materials')->cascadeOnDelete();
            $table->foreign(['purchase_unit_id', 'unit_dimension'], 'material_price_history_unit_dimension_foreign')
                ->references(['id', 'dimension'])->on('units_of_measure')->restrictOnDelete();
            $table->index(['material_id', 'effective_at']);
        });

        DB::statement('ALTER TABLE material_price_history ADD CONSTRAINT material_price_history_purchase_price_check CHECK (purchase_price >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('material_price_history');
    }
};
