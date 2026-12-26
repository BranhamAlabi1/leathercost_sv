@extends('layouts.app')
@section('title', 'Editar gasto indirecto · LeatherCost SV')
@section('content')
    <h1 class="text-2xl font-semibold text-stone-900">Editar gasto indirecto</h1>
    <p class="mt-1 text-sm text-stone-600">{{ $expense->name }}</p>
    <form method="POST" action="{{ route('overhead-expenses.update', $expense) }}" class="mt-6 rounded-lg border border-stone-200 bg-white p-6">
        @csrf @method('PUT')
        @include('overhead-expenses._form')
    </form>
@endsection
