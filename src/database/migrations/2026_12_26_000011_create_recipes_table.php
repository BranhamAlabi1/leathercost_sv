<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained('products')->cascadeOnDelete();
            $table->unsignedBigInteger('product_variant_id')->nullable();
            $table->string('name', 180);
            $table->text('description')->nullable();
            $table->boolean('is_reusable')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->foreign(['product_variant_id', 'product_id'], 'recipes_variant_product_foreign')
                ->references(['id', 'product_id'])->on('product_variants')->cascadeOnDelete();
            $table->index('product_id');
            $table->index('product_variant_id');
            $table->index('is_active');
        });

        DB::statement('ALTER TABLE recipes ADD CONSTRAINT recipes_variant_requires_product_check CHECK (product_variant_id IS NULL OR product_id IS NOT NULL)');
    }

    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
