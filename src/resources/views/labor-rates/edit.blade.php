@extends('layouts.app')
@section('title', 'Editar tarifa · LeatherCost SV')
@section('content')
    <h1 class="text-2xl font-semibold text-stone-900">Editar tarifa de mano de obra</h1>
    <p class="mt-1 text-sm text-stone-600">{{ $laborRate->name }}</p>
    <form method="POST" action="{{ route('labor-rates.update', $laborRate) }}" class="mt-6 rounded-lg border border-stone-200 bg-white p-6">
        @csrf @method('PUT')
        @include('labor-rates._form')
    </form>
@endsection
