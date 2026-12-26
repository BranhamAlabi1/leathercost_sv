@extends('layouts.app')

@section('title', 'Cómo usar la aplicación · LeatherCost SV')

@section('content')
    <div class="leather-hero mb-8 rounded-xl border border-stone-200 bg-white p-6 sm:p-10">
        <p class="inline-flex items-center gap-2 rounded-full border border-amber-700 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.22em] text-amber-800">
            <span class="h-1.5 w-1.5 rounded-full bg-amber-800"></span>
            Guía rápida
        </p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-stone-900 sm:text-4xl">Cómo usar LeatherCost SV</h1>
        <p class="mt-3 max-w-3xl text-sm leading-relaxed text-stone-600">
            LeatherCost SV te ayuda a saber cuánto cuesta fabricar cada producto de cuero y a definir sus precios de venta.
            El recorrido siempre es el mismo: cargas tus insumos, armas el producto y su receta, y luego calculas el costo.
        </p>
        <div class="mt-5 flex flex-wrap gap-3">
            <a href="{{ route('catalog.index') }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Ir al catálogo</a>
            <a href="{{ route('cost-calculations.create') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Hacer un cálculo</a>
            <a href="{{ route('guide.index') }}#preguntas" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Preguntas frecuentes</a>
        </div>
    </div>

    <section class="mb-8">
        <h2 class="text-lg font-semibold text-stone-900">Recorrido recomendado</h2>
        <p class="mt-1 text-sm text-stone-600">Sigue estos pasos en orden la primera vez que uses la aplicación.</p>

        <ol class="mt-4 grid gap-4 md:grid-cols-2">
            <li class="rounded-lg border border-stone-200 bg-white p-5">
                <div class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-sm font-semibold text-amber-900">1</span>
                    <div>
                        <h3 class="font-semibold text-stone-900">Organiza tus materiales</h3>
                        <p class="mt-1 text-sm text-stone-600">Crea categorías para agrupar tus insumos: cueros, hilos, herrajes, empaques.</p>
                        <a href="{{ route('material-categories.index') }}" class="mt-2 inline-block text-sm font-medium text-amber-800 hover:text-amber-950">Ir a Categorías →</a>
                    </div>
                </div>
            </li>
            <li class="rounded-lg border border-stone-200 bg-white p-5">
                <div class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-sm font-semibold text-amber-900">2</span>
                    <div>
                        <h3 class="font-semibold text-stone-900">Registra tus materiales</h3>
                        <p class="mt-1 text-sm text-stone-600">Indica cómo lo compras, cómo lo usas, su precio, rendimiento y desperdicio. El sistema calcula el costo por unidad de uso.</p>
                        <a href="{{ route('materials.index') }}" class="mt-2 inline-block text-sm font-medium text-amber-800 hover:text-amber-950">Ir a Materiales →</a>
                    </div>
                </div>
            </li>
            <li class="rounded-lg border border-stone-200 bg-white p-5">
                <div class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-sm font-semibold text-amber-900">3</span>
                    <div>
                        <h3 class="font-semibold text-stone-900">Crea tus productos</h3>
                        <p class="mt-1 text-sm text-stone-600">Registra cada artículo terminado, sus variantes (color, talla) y sube imágenes. La imagen principal aparece en el catálogo.</p>
                        <a href="{{ route('products.index') }}" class="mt-2 inline-block text-sm font-medium text-amber-800 hover:text-amber-950">Ir a Productos →</a>
                    </div>
                </div>
            </li>
            <li class="rounded-lg border border-stone-200 bg-white p-5">
                <div class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-sm font-semibold text-amber-900">4</span>
                    <div>
                        <h3 class="font-semibold text-stone-900">Define operaciones y tarifas</h3>
                        <p class="mt-1 text-sm text-stone-600">Las operaciones son los pasos del taller (corte, costura, acabado). Las tarifas definen cuánto cuesta la mano de obra por hora, minuto, pieza u operación.</p>
                        <div class="mt-2 flex flex-wrap gap-3 text-sm font-medium">
                            <a href="{{ route('operations.index') }}" class="text-amber-800 hover:text-amber-950">Operaciones →</a>
                            <a href="{{ route('labor-rates.index') }}" class="text-amber-800 hover:text-amber-950">Tarifas →</a>
                        </div>
                    </div>
                </div>
            </li>
            <li class="rounded-lg border border-stone-200 bg-white p-5">
                <div class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-sm font-semibold text-amber-900">5</span>
                    <div>
                        <h3 class="font-semibold text-stone-900">Arma la receta</h3>
                        <p class="mt-1 text-sm text-stone-600">Crea una receta para el producto, agrega una versión activa, indica su rendimiento y añade los componentes y operaciones necesarios.</p>
                        <a href="{{ route('recipes.index') }}" class="mt-2 inline-block text-sm font-medium text-amber-800 hover:text-amber-950">Ir a Recetas →</a>
                    </div>
                </div>
            </li>
            <li class="rounded-lg border border-stone-200 bg-white p-5">
                <div class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100 text-sm font-semibold text-amber-900">6</span>
                    <div>
                        <h3 class="font-semibold text-stone-900">Configura gastos y precios</h3>
                        <p class="mt-1 text-sm text-stone-600">Registra gastos indirectos (renta, servicios, mantenimiento) y las reglas con las que quieres calcular tus precios de detalle y mayoreo.</p>
                        <div class="mt-2 flex flex-wrap gap-3 text-sm font-medium">
                            <a href="{{ route('overhead-expenses.index') }}" class="text-amber-800 hover:text-amber-950">Gastos indirectos →</a>
                            <a href="{{ route('pricing-rules.index') }}" class="text-amber-800 hover:text-amber-950">Reglas de precio →</a>
                        </div>
                    </div>
                </div>
            </li>
            <li class="rounded-lg border border-stone-200 bg-white p-5 md:col-span-2">
                <div class="flex items-start gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-800 text-sm font-semibold text-white">7</span>
                    <div>
                        <h3 class="font-semibold text-stone-900">Calcula el costo y consulta el resultado</h3>
                        <p class="mt-1 text-sm text-stone-600">Elige una versión de receta y la cantidad a producir. El sistema guarda el cálculo con el detalle de materiales, mano de obra y gastos indirectos, y sugiere los precios de venta.</p>
                        <div class="mt-2 flex flex-wrap gap-3 text-sm font-medium">
                            <a href="{{ route('cost-calculations.create') }}" class="text-amber-800 hover:text-amber-950">Nuevo cálculo →</a>
                            <a href="{{ route('cost-calculations.index') }}" class="text-amber-800 hover:text-amber-950">Historial de cálculos →</a>
                            <a href="{{ route('catalog.index') }}" class="text-amber-800 hover:text-amber-950">Ver catálogo →</a>
                        </div>
                    </div>
                </div>
            </li>
        </ol>
    </section>

    <section class="mb-8">
        <h2 class="text-lg font-semibold text-stone-900">¿Para qué sirve cada sección?</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <article class="rounded-lg border border-stone-200 bg-white p-5">
                <h3 class="font-semibold text-stone-900">Catálogo</h3>
                <p class="mt-1 text-sm text-stone-600">Es la página principal. Muestra los productos activos con su imagen, variantes y el último costo unitario y precios sugeridos. Sirve para revisar tus productos de un vistazo.</p>
            </article>
            <article class="rounded-lg border border-stone-200 bg-white p-5">
                <h3 class="font-semibold text-stone-900">Categorías</h3>
                <p class="mt-1 text-sm text-stone-600">Agrupan los materiales. Ayudan a mantener ordenado el inventario de insumos. No son categorías de productos.</p>
            </article>
            <article class="rounded-lg border border-stone-200 bg-white p-5">
                <h3 class="font-semibold text-stone-900">Materiales</h3>
                <p class="mt-1 text-sm text-stone-600">Cada insumo que compras. Defines su unidad de compra y de uso, precio, desperdicio y mantienes el historial de precios. El costo actual se actualiza con el último precio registrado.</p>
            </article>
            <article class="rounded-lg border border-stone-200 bg-white p-5">
                <h3 class="font-semibold text-stone-900">Productos</h3>
                <p class="mt-1 text-sm text-stone-600">Los artículos que vendes. Aquí registras datos generales, variantes e imágenes. La imagen marcada como principal se usa en el catálogo.</p>
            </article>
            <article class="rounded-lg border border-stone-200 bg-white p-5">
                <h3 class="font-semibold text-stone-900">Recetas</h3>
                <p class="mt-1 text-sm text-stone-600">Explican cómo se fabrica un producto. Cada receta puede tener varias versiones. Solo una versión debe estar activa; las archivadas quedan como historial de solo lectura.</p>
            </article>
            <article class="rounded-lg border border-stone-200 bg-white p-5">
                <h3 class="font-semibold text-stone-900">Costos</h3>
                <p class="mt-1 text-sm text-stone-600">Calcula y guarda el costo de producir una cantidad usando una versión de receta. Muestra el desglose por línea, el costo unitario, los precios sugeridos y un reporte imprimible.</p>
            </article>
            <article class="rounded-lg border border-stone-200 bg-white p-5">
                <h3 class="font-semibold text-stone-900">Gastos indirectos</h3>
                <p class="mt-1 text-sm text-stone-600">Costos del taller que no pertenecen a un producto específico: renta, servicios, mantenimiento. Cada gasto tiene una regla que indica cómo repartirlo entre las unidades producidas.</p>
            </article>
            <article class="rounded-lg border border-stone-200 bg-white p-5">
                <h3 class="font-semibold text-stone-900">Reglas de precio</h3>
                <p class="mt-1 text-sm text-stone-600">Definen cómo se calcula el precio de venta: markup sobre el costo, margen deseado o precio fijo. Puedes tener reglas para detalle y mayoreo, con una predeterminada por canal.</p>
            </article>
        </div>
    </section>

    <section class="mb-8 grid gap-4 lg:grid-cols-3">
        <div class="rounded-lg border border-stone-200 bg-white p-5">
            <h2 class="font-semibold text-stone-900">Cómo se calcula el costo</h2>
            <ul class="mt-2 space-y-2 text-sm text-stone-600">
                <li><strong class="text-stone-800">Materiales:</strong> costo unitario × cantidad usada, incluyendo desperdicio.</li>
                <li><strong class="text-stone-800">Mano de obra:</strong> tarifa por tiempo o pieza, o costo directo por operación.</li>
                <li><strong class="text-stone-800">Gastos indirectos:</strong> según la regla de reparto configurada para cada gasto.</li>
                <li><strong class="text-stone-800">Costo unitario:</strong> costo total dividido entre la cantidad producida.</li>
                <li><strong class="text-stone-800">Precios sugeridos:</strong> se aplican las reglas de detalle y mayoreo.</li>
            </ul>
        </div>
        <div class="rounded-lg border border-stone-200 bg-white p-5">
            <h2 class="font-semibold text-stone-900">Estados de una versión</h2>
            <ul class="mt-2 space-y-2 text-sm text-stone-600">
                <li><strong class="text-stone-800">Borrador:</strong> la estás preparando; se puede editar.</li>
                <li><strong class="text-stone-800">Activa:</strong> es la versión disponible para calcular costos. Solo puede haber una activa por receta.</li>
                <li><strong class="text-stone-800">Archivada:</strong> queda como historial y no se puede modificar.</li>
            </ul>
        </div>
        <div class="rounded-lg border border-stone-200 bg-white p-5">
            <h2 class="font-semibold text-stone-900">Datos de demostración</h2>
            <p class="mt-2 text-sm text-stone-600">
                La aplicación incluye datos de ejemplo: 4 productos con imágenes y variantes, 10 materiales, recetas activas, operaciones, tarifas, gastos indirectos, reglas de precio y cálculos ya realizados.
            </p>
            <p class="mt-2 text-sm text-stone-600">Puedes editarlos, reemplazarlos o crear tus propios registros en cualquier momento.</p>
        </div>
    </section>

    <section id="preguntas" class="rounded-lg border border-stone-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-stone-900">Preguntas frecuentes</h2>
        <div class="mt-4 divide-y divide-stone-100">
            <details class="py-3">
                <summary class="cursor-pointer text-sm font-medium text-stone-800">¿Por qué no aparece un producto en el catálogo?</summary>
                <p class="mt-2 text-sm text-stone-600">El catálogo solo muestra productos con estado activo. Si un producto está inactivo o no tiene precio calculado, no aparecerá como tarjeta activa.</p>
            </details>
            <details class="py-3">
                <summary class="cursor-pointer text-sm font-medium text-stone-800">¿Cómo se actualiza el costo de un material?</summary>
                <p class="mt-2 text-sm text-stone-600">Cada vez que agregas o eliminas un precio en el historial del material, se toma el último precio vigente y se recalcula el costo por unidad de uso.</p>
            </details>
            <details class="py-3">
                <summary class="cursor-pointer text-sm font-medium text-stone-800">¿Por qué un cálculo no muestra precio sugerido?</summary>
                <p class="mt-2 text-sm text-stone-600">Revisa que exista una regla de precio activa y predeterminada para el canal correspondiente (detalle o mayoreo), o selecciona una regla al crear el cálculo.</p>
            </details>
            <details class="py-3">
                <summary class="cursor-pointer text-sm font-medium text-stone-800">¿Puedo cambiar el desperdicio por producto?</summary>
                <p class="mt-2 text-sm text-stone-600">Sí. En la versión de receta puedes definir un porcentaje de desperdicio por componente. Si lo dejas vacío o en 0, se usa el desperdicio predeterminado del material.</p>
            </details>
            <details class="py-3">
                <summary class="cursor-pointer text-sm font-medium text-stone-800">¿Cómo imprimo o guardo un reporte?</summary>
                <p class="mt-2 text-sm text-stone-600">En el detalle de un cálculo usa el botón de reporte. Se abre una vista lista para imprimir o guardar como PDF desde el navegador.</p>
            </details>
        </div>
    </section>
@endsection
