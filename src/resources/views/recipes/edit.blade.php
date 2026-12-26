@extends('layouts.app')
@section('title', 'Editar receta · LeatherCost SV')
@section('content')
    <h1 class="text-2xl font-semibold text-stone-900">Editar receta</h1>
    <p class="mt-1 text-sm text-stone-600">{{ $recipe->name }}</p>
    <form method="POST" action="{{ route('recipes.update', $recipe) }}" class="mt-6 rounded-lg border border-stone-200 bg-white p-6">
        @csrf @method('PUT')
        @include('recipes._form')
    </form>
@endsection
