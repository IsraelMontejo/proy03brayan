@include('partials.field', ['name' => 'name', 'label' => 'Nombre', 'type' => 'text', 'value' => $item->name ?? ''])
@include('partials.field', ['name' => 'email', 'label' => 'Correo', 'type' => 'email', 'value' => $item->email ?? ''])
@include('partials.field', ['name' => 'phone', 'label' => 'Teléfono', 'type' => 'text', 'value' => $item->phone ?? ''])
<button class="btn btn-primary">Guardar</button>
<a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancelar</a>