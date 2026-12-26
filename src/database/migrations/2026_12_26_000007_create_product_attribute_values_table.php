<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_attribute_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained('products')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained('product_variants')->cascadeOnDelete();
            $table->unsignedBigInteger('product_attribute_id');
            $table->string('attribute_data_type', 20);
            $table->unsignedBigInteger('product_attribute_option_id')->nullable();
            $table->text('text_value')->nullable();
            $table->decimal('number_value', 20, 6)->nullable();
            $table->boolean('boolean_value')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->foreign(['product_attribute_id', 'attribute_data_type'], 'pav_attribute_type_foreign')
                ->references(['id', 'data_type'])->on('product_attributes')->cascadeOnDelete();
            $table->foreign(['product_attribute_option_id', 'product_attribute_id'], 'pav_attribute_option_foreign')
                ->references(['id', 'product_attribute_id'])->on('product_attribute_options')->cascadeOnDelete();
        });

        DB::statement('ALTER TABLE product_attribute_values ADD CONSTRAINT pav_owner_check CHECK (num_nonnulls(product_id, product_variant_id) = 1)');
        DB::statement("ALTER TABLE product_attribute_values ADD CONSTRAINT pav_value_type_check CHECK (
            (attribute_data_type = 'option' AND product_attribute_option_id IS NOT NULL AND text_value IS NULL AND number_value IS NULL AND boolean_value IS NULL)
            OR (attribute_data_type = 'text' AND product_attribute_option_id IS NULL AND text_value IS NOT NULL AND number_value IS NULL AND boolean_value IS NULL)
            OR (attribute_data_type = 'number' AND product_attribute_option_id IS NULL AND text_value IS NULL AND number_value IS NOT NULL AND boolean_value IS NULL)
            OR (attribute_data_type = 'boolean' AND product_attribute_option_id IS NULL AND text_value IS NULL AND number_value IS NULL AND boolean_value IS NOT NULL)
        )");
        DB::statement('CREATE UNIQUE INDEX pav_product_attribute_unique ON product_attribute_values (product_id, product_attribute_id) WHERE product_id IS NOT NULL');
        DB::statement('CREATE UNIQUE INDEX pav_variant_attribute_unique ON product_attribute_values (product_variant_id, product_attribute_id) WHERE product_variant_id IS NOT NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('product_attribute_values');
    }
};
