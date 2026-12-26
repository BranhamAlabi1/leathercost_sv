@extends('layouts.app')

@section('title', 'Nuevo material · LeatherCost SV')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-stone-900">Nuevo material</h1>
        <p class="mt-1 text-sm text-stone-600">Define el insumo, su categoría y las unidades de compra y consumo.</p>
    </div>

    <form method="POST" action="{{ route('materials.store') }}" class="rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        @include('materials._form')
    </form>
@endsection
