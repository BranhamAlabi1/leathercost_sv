@extends('layouts.app')
@section('title', 'Nueva tarifa · LeatherCost SV')
@section('content')
    <h1 class="text-2xl font-semibold text-stone-900">Nueva tarifa de mano de obra</h1>
    <form method="POST" action="{{ route('labor-rates.store') }}" class="mt-6 rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        @include('labor-rates._form')
    </form>
@endsection
