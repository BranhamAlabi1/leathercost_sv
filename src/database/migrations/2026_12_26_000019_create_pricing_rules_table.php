<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pricing_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('pricing_method', 20);
            $table->decimal('percentage', 8, 4)->nullable();
            $table->decimal('fixed_amount', 14, 4)->nullable();
            $table->string('sales_channel', 20)->default('retail');
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->index('sales_channel');
            $table->index('is_active');
        });

        DB::statement("ALTER TABLE pricing_rules ADD CONSTRAINT pricing_rules_pricing_method_check CHECK (pricing_method IN ('markup', 'margin', 'fixed_price'))");
        DB::statement("ALTER TABLE pricing_rules ADD CONSTRAINT pricing_rules_sales_channel_check CHECK (sales_channel IN ('retail', 'wholesale'))");
        DB::statement("ALTER TABLE pricing_rules ADD CONSTRAINT pricing_rules_parameters_check CHECK (
            (pricing_method = 'fixed_price' AND fixed_amount IS NOT NULL AND percentage IS NULL)
            OR (pricing_method = 'markup' AND percentage IS NOT NULL AND percentage >= 0 AND fixed_amount IS NULL)
            OR (pricing_method = 'margin' AND percentage IS NOT NULL AND percentage >= 0 AND percentage < 100 AND fixed_amount IS NULL)
        )");
        DB::statement('CREATE UNIQUE INDEX pricing_rules_one_default_per_channel ON pricing_rules (sales_channel) WHERE is_default AND is_active');
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_rules');
    }
};
