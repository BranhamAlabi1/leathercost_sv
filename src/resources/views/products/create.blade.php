@extends('layouts.app')

@section('title', 'Nuevo producto · LeatherCost SV')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-stone-900">Nuevo producto</h1>
        <p class="mt-1 text-sm text-stone-600">Registra el producto base; las variantes se agregan después.</p>
    </div>

    <form method="POST" action="{{ route('products.store') }}" class="rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        @include('products._form')
    </form>
@endsection
