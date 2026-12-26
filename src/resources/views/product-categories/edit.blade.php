@extends('layouts.app')

@section('title', 'Editar categoría de producto · LeatherCost SV')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-stone-900">Editar categoría de producto</h1>
        <p class="mt-1 text-sm text-stone-600">{{ $productCategory->name }}</p>
    </div>

    <form method="POST" action="{{ route('product-categories.update', $productCategory) }}" class="rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        @method('PUT')
        @include('product-categories._form')
    </form>
@endsection
