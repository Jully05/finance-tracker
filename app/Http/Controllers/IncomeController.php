<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        $incomes = $request->user()->transactions()
            ->where('type', 'income')
            ->latest('transaction_date')
            ->latest('id')
            ->get();

        return view('incomes.index', compact('incomes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
            'transaction_date' => ['required', 'date'],
        ]);

        $request->user()->transactions()->create($data + ['type' => 'income']);

        return redirect()
            ->route('incomes.index')
            ->with('success', 'Pemasukan berhasil ditambahkan.');
    }
}