<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('labor_rates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('rate_type', 20);
            $table->decimal('rate_amount', 14, 4);
            $table->char('currency', 3)->default('USD');
            $table->date('effective_from')->default(DB::raw('CURRENT_DATE'));
            $table->date('effective_to')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->index('is_active');
        });

        DB::statement("ALTER TABLE labor_rates ADD CONSTRAINT labor_rates_rate_type_check CHECK (rate_type IN ('hour', 'minute', 'piece', 'operation'))");
        DB::statement('ALTER TABLE labor_rates ADD CONSTRAINT labor_rates_rate_amount_check CHECK (rate_amount >= 0)');
        DB::statement('ALTER TABLE labor_rates ADD CONSTRAINT labor_rates_effective_dates_check CHECK (effective_to IS NULL OR effective_to >= effective_from)');
    }

    public function down(): void
    {
        Schema::dropIfExists('labor_rates');
    }
};
