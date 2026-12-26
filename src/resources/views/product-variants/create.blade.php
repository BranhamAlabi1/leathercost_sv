@extends('layouts.app')

@section('title', 'Nueva variante · '.$product->name.' · LeatherCost SV')

@section('content')
    <div class="mb-6">
        <a href="{{ route('products.show', $product) }}" class="text-sm text-stone-500 hover:text-stone-800">← Volver al producto</a>
        <h1 class="mt-2 text-2xl font-semibold text-stone-900">Nueva variante</h1>
        <p class="mt-1 text-sm text-stone-600">{{ $product->name }}</p>
    </div>

    <form method="POST" action="{{ route('products.variants.store', $product) }}" class="rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        @include('product-variants._form')
    </form>
@endsection
