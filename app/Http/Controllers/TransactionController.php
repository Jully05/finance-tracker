<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'amount' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'category_id' => [
                Rule::requiredIf($request->input('type') === 'expense'),
                'nullable',
                Rule::exists('categories', 'id')->where('user_id', $user->id),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'transaction_date' => ['required', 'date'],
        ]);

        if ($data['type'] === 'income') {
            $data['category_id'] = null;
        }

        $user->transactions()->create($data);

        $label = $data['type'] === 'income' ? 'Pemasukan' : 'Pengeluaran';

        return back()->with('toast', "{$label} berhasil dicatat.");
    }
}