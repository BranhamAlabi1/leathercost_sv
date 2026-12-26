@extends('layouts.app')
@section('title', 'Nuevo gasto indirecto · LeatherCost SV')
@section('content')
    <h1 class="text-2xl font-semibold text-stone-900">Nuevo gasto indirecto</h1>
    <form method="POST" action="{{ route('overhead-expenses.store') }}" class="mt-6 rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        @include('overhead-expenses._form')
    </form>
@endsection
