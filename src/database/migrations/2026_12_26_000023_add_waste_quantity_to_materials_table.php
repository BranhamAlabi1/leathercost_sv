<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materials', function (Blueprint $table) {
            $table->decimal('default_waste_quantity', 20, 6)->default(0)->after('default_waste_percentage');
        });

        DB::statement('ALTER TABLE materials ADD CONSTRAINT materials_default_waste_quantity_check CHECK (default_waste_quantity >= 0)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE materials DROP CONSTRAINT IF EXISTS materials_default_waste_quantity_check');

        Schema::table('materials', function (Blueprint $table) {
            $table->dropColumn('default_waste_quantity');
        });
    }
};
