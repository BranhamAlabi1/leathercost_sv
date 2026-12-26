<?php

namespace Database\Seeders;

use App\Models\CostCalculation;
use App\Models\LaborRate;
use App\Models\ManufacturingOperation;
use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\OverheadExpense;
use App\Models\OverheadRule;
use App\Models\PricingRule;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductMedia;
use App\Models\Recipe;
use App\Models\RecipeVersion;
use App\Models\UnitOfMeasure;
use App\Services\CostCalculationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Cueros y pieles' => 'Pieles curtidas y badanas para la fabricación de productos.',
            'Hilos y acabados' => 'Hilos, tintes y pegamentos para unir y terminar las piezas.',
            'Herrajes y cierres' => 'Remaches, hebillas y cremalleras metálicas.',
            'Empaques y etiquetas' => 'Etiquetas de marca y cajas para entrega.',
        ];

        $materialCategories = [];

        foreach ($categories as $name => $description) {
            $materialCategories[$name] = MaterialCategory::firstOrCreate(
                ['name' => $name],
                ['description' => $description, 'is_active' => true],
            );
        }

        $units = UnitOfMeasure::query()->get()->keyBy('symbol');
        $priceDate = now()->subMonth()->startOfMonth()->setTime(9, 0);
        $previousPriceDate = now()->subMonths(3)->startOfMonth()->setTime(9, 0);

        $materials = [
            'Cuero vacuno curtido vegetal' => [
                'category_id' => $materialCategories['Cueros y pieles']->id,
                'sku' => 'DEMO-CUERO-01',
                'description' => 'Cuero de primera calidad para bolsos, billeteras y fundas.',
                'unit_dimension' => 'area',
                'purchase_unit_id' => $units['ft²']->id,
                'usage_unit_id' => $units['cm²']->id,
                'usage_per_purchase_unit' => 929.0304,
                'waste_method' => 'percentage',
                'default_waste_percentage' => 12,
                'prices' => [
                    [$previousPriceDate, 17.25, 'Precio anterior de demostración'],
                    [$priceDate, 18.50, 'Precio vigente de demostración'],
                ],
            ],
            'Badana de forro' => [
                'category_id' => $materialCategories['Cueros y pieles']->id,
                'sku' => 'DEMO-BADANA-01',
                'description' => 'Badana suave para el forro interior de los productos.',
                'unit_dimension' => 'area',
                'purchase_unit_id' => $units['m²']->id,
                'usage_unit_id' => $units['cm²']->id,
                'usage_per_purchase_unit' => 10000,
                'waste_method' => 'percentage',
                'default_waste_percentage' => 10,
                'prices' => [
                    [$priceDate, 9.80, 'Precio vigente de demostración'],
                ],
            ],
            'Hilo encerado' => [
                'category_id' => $materialCategories['Hilos y acabados']->id,
                'sku' => 'DEMO-HILO-01',
                'description' => 'Hilo resistente para costura a mano o máquina.',
                'unit_dimension' => 'count',
                'purchase_unit_id' => $units['ud']->id,
                'usage_unit_id' => $units['ud']->id,
                'usage_per_purchase_unit' => 1,
                'waste_method' => 'percentage',
                'default_waste_percentage' => 5,
                'prices' => [
                    [$priceDate, 4.50, 'Precio vigente de demostración'],
                ],
            ],
            'Tinte para cuero' => [
                'category_id' => $materialCategories['Hilos y acabados']->id,
                'sku' => 'DEMO-TINTE-01',
                'description' => 'Tinte líquido para igualar y dar acabado al cuero.',
                'unit_dimension' => 'volume',
                'purchase_unit_id' => $units['L']->id,
                'usage_unit_id' => $units['mL']->id,
                'usage_per_purchase_unit' => 1000,
                'waste_method' => 'none',
                'default_waste_percentage' => 0,
                'prices' => [
                    [$priceDate, 12.00, 'Precio vigente de demostración'],
                ],
            ],
            'Pegamento de contacto' => [
                'category_id' => $materialCategories['Hilos y acabados']->id,
                'sku' => 'DEMO-PEGAMENTO-01',
                'description' => 'Adhesivo de contacto para dobleces y refuerzos.',
                'unit_dimension' => 'volume',
                'purchase_unit_id' => $units['L']->id,
                'usage_unit_id' => $units['mL']->id,
                'usage_per_purchase_unit' => 1000,
                'waste_method' => 'percentage',
                'default_waste_percentage' => 8,
                'prices' => [
                    [$priceDate, 15.00, 'Precio vigente de demostración'],
                ],
            ],
            'Remache metálico' => [
                'category_id' => $materialCategories['Herrajes y cierres']->id,
                'sku' => 'DEMO-REMACHE-01',
                'description' => 'Remache de latón para refuerzos y sujetadores.',
                'unit_dimension' => 'count',
                'purchase_unit_id' => $units['ud']->id,
                'usage_unit_id' => $units['ud']->id,
                'usage_per_purchase_unit' => 1,
                'waste_method' => 'percentage',
                'default_waste_percentage' => 3,
                'prices' => [
                    [$priceDate, 0.35, 'Precio vigente de demostración'],
                ],
            ],
            'Cremallera metálica 25 cm' => [
                'category_id' => $materialCategories['Herrajes y cierres']->id,
                'sku' => 'DEMO-CREMALLERA-01',
                'description' => 'Cremallera metálica de 25 centímetros.',
                'unit_dimension' => 'count',
                'purchase_unit_id' => $units['ud']->id,
                'usage_unit_id' => $units['ud']->id,
                'usage_per_purchase_unit' => 1,
                'waste_method' => 'none',
                'default_waste_percentage' => 0,
                'prices' => [
                    [$priceDate, 1.20, 'Precio vigente de demostración'],
                ],
            ],
            'Hebilla metálica' => [
                'category_id' => $materialCategories['Herrajes y cierres']->id,
                'sku' => 'DEMO-HEBILLA-01',
                'description' => 'Hebilla de acero inoxidable para cinturones.',
                'unit_dimension' => 'count',
                'purchase_unit_id' => $units['ud']->id,
                'usage_unit_id' => $units['ud']->id,
                'usage_per_purchase_unit' => 1,
                'waste_method' => 'none',
                'default_waste_percentage' => 0,
                'prices' => [
                    [$priceDate, 3.50, 'Precio vigente de demostración'],
                ],
            ],
            'Etiqueta de marca' => [
                'category_id' => $materialCategories['Empaques y etiquetas']->id,
                'sku' => 'DEMO-ETIQUETA-01',
                'description' => 'Etiqueta de cuero grabada con la marca.',
                'unit_dimension' => 'count',
                'purchase_unit_id' => $units['ud']->id,
                'usage_unit_id' => $units['ud']->id,
                'usage_per_purchase_unit' => 1,
                'waste_method' => 'none',
                'default_waste_percentage' => 0,
                'prices' => [
                    [$priceDate, 0.15, 'Precio vigente de demostración'],
                ],
            ],
            'Caja de empaque' => [
                'category_id' => $materialCategories['Empaques y etiquetas']->id,
                'sku' => 'DEMO-CAJA-01',
                'description' => 'Caja de cartón reciclado para entrega del producto.',
                'unit_dimension' => 'count',
                'purchase_unit_id' => $units['ud']->id,
                'usage_unit_id' => $units['ud']->id,
                'usage_per_purchase_unit' => 1,
                'waste_method' => 'none',
                'default_waste_percentage' => 0,
                'prices' => [
                    [$priceDate, 0.85, 'Precio vigente de demostración'],
                ],
            ],
        ];

        $createdMaterials = [];

        foreach ($materials as $name => $data) {
            $prices = $data['prices'];
            unset($data['prices']);

            $material = Material::firstOrCreate(
                ['name' => $name],
                $data + ['is_active' => true],
            );

            foreach ($prices as [$effectiveAt, $price, $notes]) {
                $material->priceHistory()->firstOrCreate(
                    ['effective_at' => $effectiveAt],
                    [
                        'unit_dimension' => $material->unit_dimension,
                        'purchase_unit_id' => $material->purchase_unit_id,
                        'purchase_price' => $price,
                        'notes' => $notes,
                    ],
                );
            }

            $material->syncCurrentCostFromLatestPrice();
            $createdMaterials[$name] = $material;
        }

        $productCategories = [];

        foreach ([
            'Bolsos' => 'Bolsos y maletas de cuero.',
            'Billeteras' => 'Billeteras y tarjeteros.',
            'Cinturones' => 'Cinturones de cuero.',
            'Accesorios' => 'Fundas y otros accesorios de cuero.',
        ] as $name => $description) {
            $productCategories[$name] = ProductCategory::firstOrCreate(
                ['name' => $name],
                ['description' => $description, 'is_active' => true],
            );
        }

        $products = [
            [
                'category' => 'Bolsos',
                'name' => 'Bolso Tote Santa Ana',
                'sku' => 'DEMO-BOLSO-001',
                'description' => 'Bolso tote de cuero curtido vegetal con forro de badana, cierre superior y detalles remachados.',
                'attributes' => ['Material' => 'Cuero vacuno', 'Estilo' => 'Tote'],
                'variants' => [
                    ['name' => 'Café clásico', 'sku' => 'DEMO-BOLSO-001-CAFE', 'attributes' => ['Color' => 'Café', 'Tamaño' => 'Mediano']],
                    ['name' => 'Negro elegante', 'sku' => 'DEMO-BOLSO-001-NEGRO', 'attributes' => ['Color' => 'Negro', 'Tamaño' => 'Mediano']],
                ],
                'image' => ['slug' => 'bolso-santa-ana', 'type' => 'bag', 'alt' => 'Bolso tote de cuero color café'],
            ],
            [
                'category' => 'Billeteras',
                'name' => 'Billetera Volcán',
                'sku' => 'DEMO-BILL-001',
                'description' => 'Billetera compacta de cuero con forro de badana, costura reforzada y acabado teñido a mano.',
                'attributes' => ['Material' => 'Cuero vacuno', 'Estilo' => 'Compacta'],
                'variants' => [
                    ['name' => 'Café', 'sku' => 'DEMO-BILL-001-CAFE', 'attributes' => ['Color' => 'Café']],
                    ['name' => 'Negro', 'sku' => 'DEMO-BILL-001-NEGRO', 'attributes' => ['Color' => 'Negro']],
                ],
                'image' => ['slug' => 'billetera-volcan', 'type' => 'wallet', 'alt' => 'Billetera de cuero color café'],
            ],
            [
                'category' => 'Cinturones',
                'name' => 'Cinturón Izalco',
                'sku' => 'DEMO-CINT-001',
                'description' => 'Cinturón de cuero con hebilla metálica, costura perimetral y orificios reforzados.',
                'attributes' => ['Material' => 'Cuero vacuno', 'Ancho' => '3.5 cm'],
                'variants' => [
                    ['name' => 'Talla 32', 'sku' => 'DEMO-CINT-001-32', 'attributes' => ['Talla' => '32']],
                    ['name' => 'Talla 34', 'sku' => 'DEMO-CINT-001-34', 'attributes' => ['Talla' => '34']],
                    ['name' => 'Talla 36', 'sku' => 'DEMO-CINT-001-36', 'attributes' => ['Talla' => '36']],
                ],
                'image' => ['slug' => 'cinturon-izalco', 'type' => 'belt', 'alt' => 'Cinturón de cuero con hebilla metálica'],
            ],
            [
                'category' => 'Accesorios',
                'name' => 'Funda Apaneca 14"',
                'sku' => 'DEMO-FUNDA-001',
                'description' => 'Funda acolchada para laptop de 14 pulgadas con cierre metálico y forro suave.',
                'attributes' => ['Material' => 'Cuero vacuno', 'Para' => 'Laptop 14 pulgadas'],
                'variants' => [
                    ['name' => 'Café', 'sku' => 'DEMO-FUNDA-001-CAFE', 'attributes' => ['Color' => 'Café', 'Tamaño' => '14"']],
                    ['name' => 'Negro', 'sku' => 'DEMO-FUNDA-001-NEGRO', 'attributes' => ['Color' => 'Negro', 'Tamaño' => '14"']],
                ],
                'image' => ['slug' => 'funda-apaneca', 'type' => 'sleeve', 'alt' => 'Funda de cuero para laptop de 14 pulgadas'],
            ],
        ];

        $createdProducts = [];

        foreach ($products as $definition) {
            $product = Product::firstOrCreate(
                ['sku' => $definition['sku']],
                [
                    'category_id' => $productCategories[$definition['category']]->id,
                    'name' => $definition['name'],
                    'description' => $definition['description'],
                    'base_unit_id' => $units['ud']->id,
                    'attributes' => $definition['attributes'],
                    'is_active' => true,
                ],
            );

            foreach ($definition['variants'] as $variant) {
                $product->variants()->firstOrCreate(
                    ['name' => $variant['name']],
                    [
                        'sku' => $variant['sku'],
                        'attributes' => $variant['attributes'],
                        'is_active' => true,
                    ],
                );
            }

            $media = $definition['image'];
            $path = 'products/'.$media['slug'].'.svg';
            $existingMedia = $product->media()->where('file_path', $path)->first();

            Storage::disk('public')->put(
                $path,
                $this->productImage($definition['name'], $definition['category'], $media['type']),
            );

            if (! $existingMedia) {
                ProductMedia::create([
                    'product_id' => $product->id,
                    'file_path' => $path,
                    'alt_text' => $media['alt'],
                    'sort_order' => 1,
                    'is_primary' => ! $product->media()->where('is_primary', true)->exists(),
                ]);
            }

            $createdProducts[$definition['sku']] = $product;
        }

        $laborRates = [
            'Tarifa de taller por hora (demo)' => [
                'rate_type' => 'hour',
                'rate_amount' => 8.50,
            ],
            'Tarifa de acabado por pieza (demo)' => [
                'rate_type' => 'piece',
                'rate_amount' => 1.75,
            ],
        ];

        $createdRates = [];

        foreach ($laborRates as $name => $data) {
            $createdRates[$name] = LaborRate::firstOrCreate(
                ['name' => $name],
                $data + [
                    'currency' => 'USD',
                    'effective_from' => now()->subYear()->toDateString(),
                    'is_active' => true,
                ],
            );
        }

        $operations = [
            'Corte y patronaje (demo)' => 30,
            'Costura y armado (demo)' => 60,
            'Armado de herrajes (demo)' => 20,
            'Acabado y sellado (demo)' => 15,
        ];

        $createdOperations = [];

        foreach ($operations as $name => $duration) {
            $createdOperations[$name] = ManufacturingOperation::firstOrCreate(
                ['name' => $name],
                [
                    'description' => 'Operación de demostración del taller.',
                    'default_duration_minutes' => $duration,
                    'is_active' => true,
                ],
            );
        }

        $expenses = [
            'Alquiler de taller (demo)' => [
                'expense_type' => 'rent',
                'amount' => 450,
                'allocation_method' => 'per_unit',
                'allocation_value' => 120,
            ],
            'Servicios básicos (demo)' => [
                'expense_type' => 'utilities',
                'amount' => 120,
                'allocation_method' => 'per_unit',
                'allocation_value' => 120,
            ],
            'Mantenimiento de máquinas (demo)' => [
                'expense_type' => 'maintenance',
                'amount' => 80,
                'allocation_method' => 'labor_time',
                'allocation_value' => 2400,
            ],
        ];

        foreach ($expenses as $name => $data) {
            $expense = OverheadExpense::firstOrCreate(
                ['name' => $name],
                [
                    'expense_type' => $data['expense_type'],
                    'amount' => $data['amount'],
                    'currency' => 'USD',
                    'frequency' => 'monthly',
                    'effective_from' => now()->subYear()->toDateString(),
                    'notes' => 'Gasto indirecto de demostración.',
                    'is_active' => true,
                ],
            );

            if ($expense->rules()->where('is_active', true)->doesntExist()) {
                OverheadRule::create([
                    'overhead_expense_id' => $expense->id,
                    'allocation_method' => $data['allocation_method'],
                    'allocation_value' => $data['allocation_value'],
                    'is_active' => true,
                ]);
            }
        }

        $pricingRules = [
            'Detalle estándar (demo)' => [
                'pricing_method' => 'markup',
                'percentage' => 45,
                'fixed_amount' => null,
                'sales_channel' => 'retail',
                'is_default' => true,
            ],
            'Mayoreo estándar (demo)' => [
                'pricing_method' => 'margin',
                'percentage' => 25,
                'fixed_amount' => null,
                'sales_channel' => 'wholesale',
                'is_default' => true,
            ],
            'Precio fijo promocional (demo)' => [
                'pricing_method' => 'fixed_price',
                'percentage' => null,
                'fixed_amount' => 149.99,
                'sales_channel' => 'retail',
                'is_default' => false,
            ],
        ];

        foreach ($pricingRules as $name => $data) {
            $existing = PricingRule::where('name', $name)->first();

            if ($existing) {
                continue;
            }

            $hasDefault = $data['is_default']
                && PricingRule::where('sales_channel', $data['sales_channel'])
                    ->where('is_default', true)
                    ->where('is_active', true)
                    ->exists();

            $data['name'] = $name;
            $data['is_default'] = $data['is_default'] && ! $hasDefault;
            $data['is_active'] = true;

            PricingRule::create($data);
        }

        $retailRule = PricingRule::where('sales_channel', 'retail')
            ->where('is_default', true)
            ->where('is_active', true)
            ->first();
        $wholesaleRule = PricingRule::where('sales_channel', 'wholesale')
            ->where('is_default', true)
            ->where('is_active', true)
            ->first();

        $recipes = [
            [
                'product' => 'DEMO-BOLSO-001',
                'name' => 'Receta Bolso Tote Santa Ana',
                'description' => 'Receta de demostración para un bolso tote con forro, cierre y refuerzos.',
                'quantity' => 10,
                'components' => [
                    'Cuero vacuno curtido vegetal' => 3500,
                    'Badana de forro' => 2500,
                    'Hilo encerado' => 1,
                    'Pegamento de contacto' => 60,
                    'Cremallera metálica 25 cm' => 1,
                    'Remache metálico' => 8,
                    'Etiqueta de marca' => 1,
                    'Caja de empaque' => 1,
                ],
                'operations' => [
                    ['Corte y patronaje (demo)', 'Tarifa de taller por hora (demo)', 35, 0],
                    ['Costura y armado (demo)', 'Tarifa de taller por hora (demo)', 75, 0],
                    ['Armado de herrajes (demo)', 'Tarifa de taller por hora (demo)', 20, 0],
                    ['Acabado y sellado (demo)', 'Tarifa de acabado por pieza (demo)', 15, 0],
                ],
            ],
            [
                'product' => 'DEMO-BILL-001',
                'name' => 'Receta Billetera Volcán',
                'description' => 'Receta de demostración para una billetera compacta con forro y acabado a mano.',
                'quantity' => 25,
                'components' => [
                    'Cuero vacuno curtido vegetal' => 650,
                    'Badana de forro' => 450,
                    'Hilo encerado' => 0.25,
                    'Tinte para cuero' => 5,
                    'Pegamento de contacto' => 15,
                    'Etiqueta de marca' => 1,
                    'Caja de empaque' => 1,
                ],
                'operations' => [
                    ['Corte y patronaje (demo)', 'Tarifa de taller por hora (demo)', 15, 0],
                    ['Costura y armado (demo)', 'Tarifa de taller por hora (demo)', 30, 0],
                    ['Acabado y sellado (demo)', 'Tarifa de acabado por pieza (demo)', 10, 0],
                ],
            ],
            [
                'product' => 'DEMO-CINT-001',
                'name' => 'Receta Cinturón Izalco',
                'description' => 'Receta de demostración para un cinturón con hebilla metálica y costura perimetral.',
                'quantity' => 15,
                'components' => [
                    'Cuero vacuno curtido vegetal' => 1200,
                    'Hilo encerado' => 0.5,
                    'Tinte para cuero' => 8,
                    'Hebilla metálica' => 1,
                    'Remache metálico' => 4,
                    'Etiqueta de marca' => 1,
                    'Caja de empaque' => 1,
                ],
                'operations' => [
                    ['Corte y patronaje (demo)', 'Tarifa de taller por hora (demo)', 20, 0],
                    ['Costura y armado (demo)', 'Tarifa de taller por hora (demo)', 25, 0],
                    ['Armado de herrajes (demo)', 'Tarifa de taller por hora (demo)', 10, 0],
                    ['Acabado y sellado (demo)', 'Tarifa de acabado por pieza (demo)', 10, 0],
                ],
            ],
            [
                'product' => 'DEMO-FUNDA-001',
                'name' => 'Receta Funda Apaneca 14"',
                'description' => 'Receta de demostración para una funda acolchada con cierre metálico.',
                'quantity' => 8,
                'components' => [
                    'Cuero vacuno curtido vegetal' => 2800,
                    'Badana de forro' => 1800,
                    'Hilo encerado' => 0.75,
                    'Pegamento de contacto' => 45,
                    'Cremallera metálica 25 cm' => 1,
                    'Remache metálico' => 4,
                    'Etiqueta de marca' => 1,
                    'Caja de empaque' => 1,
                ],
                'operations' => [
                    ['Corte y patronaje (demo)', 'Tarifa de taller por hora (demo)', 30, 0],
                    ['Costura y armado (demo)', 'Tarifa de taller por hora (demo)', 50, 0],
                    ['Armado de herrajes (demo)', 'Tarifa de taller por hora (demo)', 15, 0],
                    ['Acabado y sellado (demo)', 'Tarifa de acabado por pieza (demo)', 12, 0],
                ],
            ],
        ];

        $service = app(CostCalculationService::class);

        foreach ($recipes as $definition) {
            $product = $createdProducts[$definition['product']];

            $recipe = Recipe::firstOrCreate(
                ['name' => $definition['name']],
                [
                    'product_id' => $product->id,
                    'description' => $definition['description'],
                    'is_reusable' => true,
                    'is_active' => true,
                ],
            );

            $version = RecipeVersion::firstOrCreate(
                ['recipe_id' => $recipe->id, 'version_number' => 1],
                [
                    'yield_quantity' => 1,
                    'notes' => 'Versión activa de demostración.',
                    'status' => 'active',
                ],
            );

            $componentOrder = 1;

            foreach ($definition['components'] as $materialName => $quantity) {
                $material = $createdMaterials[$materialName];

                $version->components()->firstOrCreate(
                    ['material_id' => $material->id],
                    [
                        'unit_dimension' => $material->unit_dimension,
                        'quantity' => $quantity,
                        'unit_id' => $material->usage_unit_id,
                        'waste_percentage' => 0,
                        'notes' => null,
                        'sort_order' => $componentOrder++,
                    ],
                );
            }

            foreach ($definition['operations'] as $index => [$operationName, $rateName, $duration, $directCost]) {
                $operation = $createdOperations[$operationName];
                $rate = $createdRates[$rateName];

                $version->operations()->firstOrCreate(
                    ['operation_id' => $operation->id],
                    [
                        'labor_rate_id' => $rate->id,
                        'duration_minutes' => $duration,
                        'quantity' => 1,
                        'direct_cost' => $directCost,
                        'sort_order' => $index + 1,
                        'notes' => null,
                    ],
                );
            }

            if (! CostCalculation::where('recipe_version_id', $version->id)
                ->where('notes', 'Cálculo de demostración')
                ->exists()) {
                $service->calculate(
                    $version,
                    $definition['quantity'],
                    $retailRule,
                    $wholesaleRule,
                    'Cálculo de demostración',
                );
            }
        }
    }

    private function productImage(string $title, string $category, string $type): string
    {
        $safeTitle = htmlspecialchars($title, ENT_QUOTES | ENT_XML1, 'UTF-8');
        $safeCategory = htmlspecialchars(mb_strtoupper($category), ENT_QUOTES | ENT_XML1, 'UTF-8');

        $shape = match ($type) {
            'bag' => '<rect x="270" y="230" width="260" height="210" rx="34" fill="#b06c3c"/><path d="M330 235 C330 135 470 135 470 235" fill="none" stroke="#e2b27c" stroke-width="18" stroke-linecap="round"/><rect x="310" y="320" width="180" height="12" rx="6" fill="#f3d3a5"/><circle cx="490" cy="300" r="10" fill="#f7e0bd"/>',
            'wallet' => '<rect x="230" y="255" width="340" height="190" rx="28" fill="#bb7543"/><path d="M230 320 C310 355 490 355 570 320" fill="none" stroke="#f1cc99" stroke-width="12"/><rect x="355" y="350" width="90" height="42" rx="10" fill="#6f4327"/><circle cx="400" cy="371" r="12" fill="#f7e0bd"/>',
            'belt' => '<rect x="150" y="330" width="500" height="64" rx="28" fill="#b06c3c"/><rect x="550" y="308" width="100" height="108" rx="16" fill="none" stroke="#e0b67e" stroke-width="16"/><rect x="595" y="308" width="12" height="108" fill="#e0b67e"/>'.'<circle cx="270" cy="362" r="8" fill="#2a190e"/><circle cx="315" cy="362" r="8" fill="#2a190e"/><circle cx="360" cy="362" r="8" fill="#2a190e"/>',
            default => '<rect x="240" y="215" width="320" height="235" rx="30" fill="#8a532e"/><rect x="270" y="240" width="260" height="185" rx="20" fill="#c07c49"/><path d="M270 420 H530" stroke="#f1cc99" stroke-width="10"/><circle cx="510" cy="420" r="14" fill="#f7e0bd"/><circle cx="280" cy="310" r="44" fill="#f7e0bd" opacity="0.85"/>',
        };

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600" viewBox="0 0 800 600" role="img" aria-label="{$safeTitle}">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#3b2416"/>
      <stop offset="100%" stop-color="#1c110a"/>
    </linearGradient>
    <linearGradient id="floor" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="#5a3820"/>
      <stop offset="100%" stop-color="#24150c"/>
    </linearGradient>
  </defs>
  <rect width="800" height="600" fill="url(#bg)"/>
  <circle cx="660" cy="110" r="130" fill="#c98a52" opacity="0.18"/>
  <circle cx="110" cy="500" r="170" fill="#a8794f" opacity="0.13"/>
  <rect x="0" y="470" width="800" height="130" fill="url(#floor)" opacity="0.75"/>
  <rect x="26" y="26" width="748" height="548" rx="24" fill="none" stroke="#e0ae78" stroke-opacity="0.28" stroke-width="2" stroke-dasharray="9 9"/>
  {$shape}
  <text x="400" y="515" text-anchor="middle" font-family="Georgia, serif" font-size="30" font-weight="700" fill="#f9ecda">{$safeTitle}</text>
  <text x="400" y="550" text-anchor="middle" font-family="Arial, sans-serif" font-size="16" letter-spacing="3" fill="#d3b28c">{$safeCategory} · LEATHERCOST SV</text>
</svg>
SVG;
    }
}
