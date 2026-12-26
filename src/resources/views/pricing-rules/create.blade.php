@extends('layouts.app')
@section('title', 'Nueva regla de precio · LeatherCost SV')
@section('content')
    <h1 class="text-2xl font-semibold text-stone-900">Nueva regla de precio</h1>
    <form method="POST" action="{{ route('pricing-rules.store') }}" class="mt-6 rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        @include('pricing-rules._form')
    </form>
@endsection
