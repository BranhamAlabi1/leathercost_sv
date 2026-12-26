@extends('layouts.app')

@section('title', 'Editar material · LeatherCost SV')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-stone-900">Editar material</h1>
        <p class="mt-1 text-sm text-stone-600">{{ $material->name }}</p>
    </div>

    <form method="POST" action="{{ route('materials.update', $material) }}" class="rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        @method('PUT')
        @include('materials._form')
    </form>
@endsection
