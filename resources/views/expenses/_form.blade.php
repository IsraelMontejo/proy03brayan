@include('partials.field', ['name' => 'concept', 'label' => 'Concepto', 'type' => 'text', 'value' => $item->concept ?? ''])
@include('partials.field', ['name' => 'amount', 'label' => 'Monto', 'type' => 'number', 'value' => $item->amount ?? ''])
@include('partials.field', ['name' => 'spent_on', 'label' => 'Fecha', 'type' => 'date', 'value' => $item->spent_on ?? ''])
<button class="btn btn-primary">Guardar</button>
<a href="{{ route('expenses.index') }}" class="btn btn-secondary">Cancelar</a>