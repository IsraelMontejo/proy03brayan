@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <h4>Hola, {{ auth()->user()->name }}</h4>
    <p>Tu rol: <strong>{{ auth()->user()->role }}</strong></p>
    <div class="list-group">
        @if (auth()->user()->role === 'admin')
            <a class="list-group-item" href="{{ route('classifications.index') }}">Clasificaciones</a>
        @endif
        @if (Route::has('customers.index'))
            <a class="list-group-item" href="{{ route('customers.index') }}">Clientes</a>
        @endif
        @if (auth()->user()->role === 'admin' && Route::has('suppliers.index'))
            <a class="list-group-item" href="{{ route('suppliers.index') }}">Proveedores</a>
        @endif
        @if (auth()->user()->role === 'admin' && Route::has('employees.index'))
            <a class="list-group-item" href="{{ route('employees.index') }}">Empleados</a>
        @endif
        @if (Route::has('expenses.index'))
            <a class="list-group-item" href="{{ route('expenses.index') }}">Gastos</a>
        @endif
    </div>
@endsection