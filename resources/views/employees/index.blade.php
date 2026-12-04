@extends('layouts.app')

@section('title', 'Empleados')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h4>Empleados</h4>
        <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">Nuevo empleado</a>
    </div>
    <table class="table table-striped">
        <thead>
            <tr><th>Nombre</th><th>Puesto</th><th>Sueldo</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->position }}</td>
                    <td>{{ $item->salary }}</td>
                    <td class="text-end">
                        <a href="{{ route('employees.edit', $item) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form method="POST" action="{{ route('employees.destroy', $item) }}" class="d-inline"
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