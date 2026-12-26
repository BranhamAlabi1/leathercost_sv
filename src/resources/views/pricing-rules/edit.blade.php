@extends('layouts.app')
@section('title', 'Editar regla de precio · LeatherCost SV')
@section('content')
    <h1 class="text-2xl font-semibold text-stone-900">Editar regla de precio</h1>
    <p class="mt-1 text-sm text-stone-600">{{ $pricingRule->name }}</p>
    <form method="POST" action="{{ route('pricing-rules.update', $pricingRule) }}" class="mt-6 rounded-lg border border-stone-200 bg-white p-6">
        @csrf @method('PUT')
        @include('pricing-rules._form')
    </form>
@endsection
