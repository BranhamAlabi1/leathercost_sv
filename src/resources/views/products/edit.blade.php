@extends('layouts.app')

@section('title', 'Editar producto · LeatherCost SV')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-stone-900">Editar producto</h1>
        <p class="mt-1 text-sm text-stone-600">{{ $product->name }}</p>
    </div>

    <form method="POST" action="{{ route('products.update', $product) }}" class="rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        @method('PUT')
        @include('products._form')
    </form>
@endsection
