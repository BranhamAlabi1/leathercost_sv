@extends('layouts.app')

@section('title', 'Nueva categoría de producto · LeatherCost SV')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-stone-900">Nueva categoría de producto</h1>
        <p class="mt-1 text-sm text-stone-600">Agrupa productos similares para definir atributos y organizar el catálogo.</p>
    </div>

    <form method="POST" action="{{ route('product-categories.store') }}" class="rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        @include('product-categories._form')
    </form>
@endsection
