@extends('layouts.app')
@section('title', 'Nueva operación · LeatherCost SV')
@section('content')
    <h1 class="text-2xl font-semibold text-stone-900">Nueva operación</h1>
    <form method="POST" action="{{ route('operations.store') }}" class="mt-6 rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        @include('operations._form')
    </form>
@endsection
