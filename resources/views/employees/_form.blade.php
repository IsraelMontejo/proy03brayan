@include('partials.field', ['name' => 'name', 'label' => 'Nombre', 'type' => 'text', 'value' => $item->name ?? ''])
@include('partials.field', ['name' => 'position', 'label' => 'Puesto', 'type' => 'text', 'value' => $item->position ?? ''])
@include('partials.field', ['name' => 'salary', 'label' => 'Sueldo', 'type' => 'number', 'value' => $item->salary ?? ''])
<button class="btn btn-primary">Guardar</button>
<a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancelar</a>