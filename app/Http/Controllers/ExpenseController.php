<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $user->ensureDefaultCategories();

        $categories = $user->categories()->orderBy('name')->get();
        $expenses = $user->transactions()
            ->with('category')
            ->where('type', 'expense')
            ->latest('transaction_date')
            ->latest('id')
            ->get();

        return view('expenses.index', compact('categories', 'expenses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('user_id', $request->user()->id),
            ],
            'amount' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
            'transaction_date' => ['required', 'date'],
        ]);

        $request->user()->transactions()->create($data + ['type' => 'expense']);

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }
}