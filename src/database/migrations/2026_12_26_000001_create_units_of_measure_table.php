<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units_of_measure', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('symbol', 20)->unique();
            $table->string('dimension', 20);
            $table->decimal('conversion_factor', 20, 10);
            $table->boolean('is_base_unit')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->unique(['id', 'dimension'], 'units_of_measure_id_dimension_unique');
        });

        DB::statement("ALTER TABLE units_of_measure ADD CONSTRAINT units_of_measure_dimension_check CHECK (dimension IN ('length', 'area', 'mass', 'volume', 'count', 'time'))");
        DB::statement('ALTER TABLE units_of_measure ADD CONSTRAINT units_of_measure_conversion_factor_check CHECK (conversion_factor > 0)');
        DB::statement('CREATE UNIQUE INDEX units_of_measure_one_base_per_dimension ON units_of_measure (dimension) WHERE is_base_unit');

        DB::table('units_of_measure')->insertOrIgnore([
            ['name' => 'Metro', 'symbol' => 'm', 'dimension' => 'length', 'conversion_factor' => 1, 'is_base_unit' => true],
            ['name' => 'Centímetro', 'symbol' => 'cm', 'dimension' => 'length', 'conversion_factor' => 0.01, 'is_base_unit' => false],
            ['name' => 'Milímetro', 'symbol' => 'mm', 'dimension' => 'length', 'conversion_factor' => 0.001, 'is_base_unit' => false],
            ['name' => 'Pulgada', 'symbol' => 'in', 'dimension' => 'length', 'conversion_factor' => 0.0254, 'is_base_unit' => false],
            ['name' => 'Metro cuadrado', 'symbol' => 'm²', 'dimension' => 'area', 'conversion_factor' => 1, 'is_base_unit' => true],
            ['name' => 'Centímetro cuadrado', 'symbol' => 'cm²', 'dimension' => 'area', 'conversion_factor' => 0.0001, 'is_base_unit' => false],
            ['name' => 'Pie cuadrado', 'symbol' => 'ft²', 'dimension' => 'area', 'conversion_factor' => 0.09290304, 'is_base_unit' => false],
            ['name' => 'Kilogramo', 'symbol' => 'kg', 'dimension' => 'mass', 'conversion_factor' => 1, 'is_base_unit' => true],
            ['name' => 'Gramo', 'symbol' => 'g', 'dimension' => 'mass', 'conversion_factor' => 0.001, 'is_base_unit' => false],
            ['name' => 'Litro', 'symbol' => 'L', 'dimension' => 'volume', 'conversion_factor' => 1, 'is_base_unit' => true],
            ['name' => 'Mililitro', 'symbol' => 'mL', 'dimension' => 'volume', 'conversion_factor' => 0.001, 'is_base_unit' => false],
            ['name' => 'Unidad', 'symbol' => 'ud', 'dimension' => 'count', 'conversion_factor' => 1, 'is_base_unit' => true],
            ['name' => 'Hora', 'symbol' => 'h', 'dimension' => 'time', 'conversion_factor' => 1, 'is_base_unit' => true],
            ['name' => 'Minuto', 'symbol' => 'min', 'dimension' => 'time', 'conversion_factor' => 0.0166666667, 'is_base_unit' => false],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('units_of_measure');
    }
};
