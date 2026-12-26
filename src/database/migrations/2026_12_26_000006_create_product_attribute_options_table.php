<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_attribute_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_attribute_id')->constrained('product_attributes')->cascadeOnDelete();
            $table->string('value', 120);
            $table->timestampTz('created_at')->useCurrent();

            $table->unique(['product_attribute_id', 'value']);
            $table->unique(['id', 'product_attribute_id'], 'product_attribute_options_id_attribute_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_attribute_options');
    }
};
