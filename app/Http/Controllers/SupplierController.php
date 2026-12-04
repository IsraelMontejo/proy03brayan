<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    private function rules(): array
    {
        return [
            'company' => ['required', 'string', 'max:120'],
            'contact' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:120'],
        ];
    }

    public function index(): View
    {
        return view('suppliers.index', ['items' => Supplier::latest()->paginate(10)]);
    }

    public function create(): View
    {
        return view('suppliers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Supplier::create($request->validate($this->rules()));

        return to_route('suppliers.index')->with('success', 'Registro creado.');
    }

    public function edit(Supplier $supplier): View
    {
        return view('suppliers.edit', ['item' => $supplier]);
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($request->validate($this->rules()));

        return to_route('suppliers.index')->with('success', 'Registro actualizado.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        $supplier->delete();

        return to_route('suppliers.index')->with('success', 'Registro eliminado.');
    }
}
