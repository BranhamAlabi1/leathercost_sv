@extends('layouts.app')
@section('title', 'Nueva versión · '.$recipe->name.' · LeatherCost SV')
@section('content')
    <a href="{{ route('recipes.show', $recipe) }}" class="text-sm text-stone-500 hover:text-stone-800">← Volver a la receta</a>
    <h1 class="mt-2 text-2xl font-semibold text-stone-900">Nueva versión</h1>
    <p class="mt-1 text-sm text-stone-600">{{ $recipe->name }}</p>
    <form method="POST" action="{{ route('recipes.versions.store', $recipe) }}" class="mt-6 rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        @include('recipe-versions._form')
    </form>
@endsection
