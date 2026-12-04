@extends('layouts.app')

@section('title', 'Proveedores')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h4>Proveedores</h4>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm">Nuevo proveedor</a>
    </div>
    <table class="table table-striped">
        <thead>
            <tr><th>Empresa</th><th>Contacto</th><th>Teléfono</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $item->company }}</td>
                    <td>{{ $item->contact }}</td>
                    <td>{{ $item->phone }}</td>
                    <td class="text-end">
                        <a href="{{ route('suppliers.edit', $item) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form method="POST" action="{{ route('suppliers.destroy', $item) }}" class="d-inline"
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