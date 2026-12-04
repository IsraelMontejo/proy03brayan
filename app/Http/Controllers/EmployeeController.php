<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'position' => ['required', 'string', 'max:120'],
            'salary' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function index(): View
    {
        return view('employees.index', ['items' => Employee::latest()->paginate(10)]);
    }

    public function create(): View
    {
        return view('employees.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Employee::create($request->validate($this->rules()));

        return to_route('employees.index')->with('success', 'Registro creado.');
    }

    public function edit(Employee $employee): View
    {
        return view('employees.edit', ['item' => $employee]);
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $employee->update($request->validate($this->rules()));

        return to_route('employees.index')->with('success', 'Registro actualizado.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return to_route('employees.index')->with('success', 'Registro eliminado.');
    }
}
