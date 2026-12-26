<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained('products')->cascadeOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained('product_variants')->cascadeOnDelete();
            $table->text('file_path');
            $table->string('alt_text', 220)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_primary')->default(false);
            $table->timestampTz('created_at')->useCurrent();

            $table->index('product_id');
            $table->index('product_variant_id');
        });

        DB::statement('ALTER TABLE product_media ADD CONSTRAINT product_media_owner_check CHECK (num_nonnulls(product_id, product_variant_id) = 1)');
        DB::statement('CREATE UNIQUE INDEX product_media_one_primary_per_product ON product_media (product_id) WHERE is_primary AND product_id IS NOT NULL');
        DB::statement('CREATE UNIQUE INDEX product_media_one_primary_per_variant ON product_media (product_variant_id) WHERE is_primary AND product_variant_id IS NOT NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('product_media');
    }
};
