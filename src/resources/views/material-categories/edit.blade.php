@extends('layouts.app')

@section('title', 'Editar categoría de material | LeatherCost SV')

@section('content')
    <div class="mb-6">
        <a href="{{ route('material-categories.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">&larr; Volver a categorías</a>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-stone-900">Editar categoría de material</h1>
    </div>

    @include('material-categories._form', ['materialCategory' => $materialCategory])
@endsection
