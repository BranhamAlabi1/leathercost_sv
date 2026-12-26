<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manufacturing_operations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->unique();
            $table->text('description')->nullable();
            $table->decimal('default_duration_minutes', 12, 3)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();
        });

        DB::statement('ALTER TABLE manufacturing_operations ADD CONSTRAINT manufacturing_operations_default_duration_check CHECK (default_duration_minutes IS NULL OR default_duration_minutes >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('manufacturing_operations');
    }
};
