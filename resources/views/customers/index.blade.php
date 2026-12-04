@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h4>Clientes</h4>
        <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm">Nuevo cliente</a>
    </div>
    <table class="table table-striped">
        <thead>
            <tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->phone }}</td>
                    <td class="text-end">
                        <a href="{{ route('customers.edit', $item) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form method="POST" action="{{ route('customers.destroy', $item) }}" class="d-inline"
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