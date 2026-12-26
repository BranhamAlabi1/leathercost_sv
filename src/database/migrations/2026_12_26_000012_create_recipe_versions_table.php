<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipe_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_id')->constrained('recipes')->cascadeOnDelete();
            $table->integer('version_number');
            $table->decimal('yield_quantity', 14, 4)->default(1);
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->unique(['recipe_id', 'version_number']);
        });

        DB::statement('ALTER TABLE recipe_versions ADD CONSTRAINT recipe_versions_version_number_check CHECK (version_number > 0)');
        DB::statement('ALTER TABLE recipe_versions ADD CONSTRAINT recipe_versions_yield_quantity_check CHECK (yield_quantity > 0)');
        DB::statement("ALTER TABLE recipe_versions ADD CONSTRAINT recipe_versions_status_check CHECK (status IN ('draft', 'active', 'archived'))");
        DB::statement("CREATE UNIQUE INDEX recipe_versions_one_active_per_recipe ON recipe_versions (recipe_id) WHERE status = 'active'");
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_versions');
    }
};
