<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('product_categories')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('data_type', 20);
            $table->boolean('is_required')->default(false);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->unique(['category_id', 'name']);
            $table->unique(['id', 'data_type'], 'product_attributes_id_type_unique');
        });

        DB::statement("ALTER TABLE product_attributes ADD CONSTRAINT product_attributes_data_type_check CHECK (data_type IN ('text', 'number', 'boolean', 'option'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('product_attributes');
    }
};
