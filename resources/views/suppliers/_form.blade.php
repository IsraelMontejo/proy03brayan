@include('partials.field', ['name' => 'company', 'label' => 'Empresa', 'type' => 'text', 'value' => $item->company ?? ''])
@include('partials.field', ['name' => 'contact', 'label' => 'Contacto', 'type' => 'text', 'value' => $item->contact ?? ''])
@include('partials.field', ['name' => 'phone', 'label' => 'Teléfono', 'type' => 'text', 'value' => $item->phone ?? ''])
<button class="btn btn-primary">Guardar</button>
<a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Cancelar</a>