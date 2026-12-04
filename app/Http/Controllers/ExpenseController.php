<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    private function rules(): array
    {
        return [
            'concept' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'numeric', 'min:0'],
            'spent_on' => ['required', 'date'],
        ];
    }

    public function index(): View
    {
        return view('expenses.index', ['items' => Expense::latest()->paginate(10)]);
    }

    public function create(): View
    {
        return view('expenses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Expense::create($request->validate($this->rules()));

        return to_route('expenses.index')->with('success', 'Registro creado.');
    }

    public function edit(Expense $expense): View
    {
        return view('expenses.edit', ['item' => $expense]);
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $expense->update($request->validate($this->rules()));

        return to_route('expenses.index')->with('success', 'Registro actualizado.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $expense->delete();

        return to_route('expenses.index')->with('success', 'Registro eliminado.');
    }
}
