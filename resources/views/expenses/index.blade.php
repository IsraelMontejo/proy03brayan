@extends('layouts.app')

@section('title', 'Gastos')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h4>Gastos</h4>
        <a href="{{ route('expenses.create') }}" class="btn btn-primary btn-sm">Nuevo gasto</a>
    </div>
    <table class="table table-striped">
        <thead>
            <tr><th>Concepto</th><th>Monto</th><th>Fecha</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $item->concept }}</td>
                    <td>{{ $item->amount }}</td>
                    <td>{{ $item->spent_on }}</td>
                    <td class="text-end">
                        <a href="{{ route('expenses.edit', $item) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form method="POST" action="{{ route('expenses.destroy', $item) }}" class="d-inline"
                            onsubmit="return confirm('¿Eliminar este registro?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Sin registros.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $items->links('pagination::bootstrap-5') }}
@endsection