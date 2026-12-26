@extends('layouts.app')
@section('title', 'Editar operación · LeatherCost SV')
@section('content')
    <h1 class="text-2xl font-semibold text-stone-900">Editar operación</h1>
    <p class="mt-1 text-sm text-stone-600">{{ $operation->name }}</p>
    <form method="POST" action="{{ route('operations.update', $operation) }}" class="mt-6 rounded-lg border border-stone-200 bg-white p-6">
        @csrf @method('PUT')
        @include('operations._form')
    </form>
@endsection
