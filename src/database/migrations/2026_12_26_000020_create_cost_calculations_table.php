<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cost_calculations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->unsignedBigInteger('product_variant_id')->nullable();
            $table->foreignId('recipe_version_id')->nullable()->constrained('recipe_versions')->nullOnDelete();
            $table->foreignId('retail_pricing_rule_id')->nullable()->constrained('pricing_rules')->nullOnDelete();
            $table->foreignId('wholesale_pricing_rule_id')->nullable()->constrained('pricing_rules')->nullOnDelete();
            $table->decimal('quantity', 14, 4)->default(1);
            $table->decimal('material_cost', 14, 4)->default(0);
            $table->decimal('labor_cost', 14, 4)->default(0);
            $table->decimal('overhead_cost', 14, 4)->default(0);
            $table->decimal('total_cost', 14, 4)->default(0);
            $table->decimal('unit_cost', 14, 4)->default(0);
            $table->decimal('suggested_retail_price', 14, 4)->nullable();
            $table->decimal('suggested_wholesale_price', 14, 4)->nullable();
            $table->char('currency', 3)->default('USD');
            $table->jsonb('snapshot')->default(DB::raw("'{}'::jsonb"));
            $table->timestampTz('calculated_at')->useCurrent();
            $table->text('notes')->nullable();

            $table->foreign(['product_variant_id', 'product_id'], 'cost_calculations_variant_product_foreign')
                ->references(['id', 'product_id'])->on('product_variants')->nullOnDelete();
            $table->index('product_id');
            $table->index('product_variant_id');
            $table->index('recipe_version_id');
            $table->index('retail_pricing_rule_id');
            $table->index('wholesale_pricing_rule_id');
            $table->index('calculated_at');
        });

        DB::statement('ALTER TABLE cost_calculations ADD CONSTRAINT cost_calculations_variant_requires_product_check CHECK (product_variant_id IS NULL OR product_id IS NOT NULL)');
        DB::statement('ALTER TABLE cost_calculations ADD CONSTRAINT cost_calculations_quantity_check CHECK (quantity > 0)');
        DB::statement('ALTER TABLE cost_calculations ADD CONSTRAINT cost_calculations_costs_check CHECK (material_cost >= 0 AND labor_cost >= 0 AND overhead_cost >= 0 AND total_cost >= 0 AND unit_cost >= 0)');
        DB::statement('ALTER TABLE cost_calculations ADD CONSTRAINT cost_calculations_prices_check CHECK ((suggested_retail_price IS NULL OR suggested_retail_price >= 0) AND (suggested_wholesale_price IS NULL OR suggested_wholesale_price >= 0))');
    }

    public function down(): void
    {
        Schema::dropIfExists('cost_calculations');
    }
};
