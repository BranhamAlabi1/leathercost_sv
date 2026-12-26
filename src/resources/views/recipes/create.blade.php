@extends('layouts.app')
@section('title', 'Nueva receta · LeatherCost SV')
@section('content')
    <h1 class="text-2xl font-semibold text-stone-900">Nueva receta</h1>
    <p class="mt-1 text-sm text-stone-600">Después de crearla podrás agregar versiones, componentes y operaciones.</p>
    <form method="POST" action="{{ route('recipes.store') }}" class="mt-6 rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        @include('recipes._form')
    </form>
@endsection
