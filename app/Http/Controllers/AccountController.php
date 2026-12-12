<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function show(Request $request)
    {
        return view('account.show', ['user' => $request->user()]);
    }

    public function updateBudget(Request $request)
    {
        $data = $request->validate([
            'monthly_budget' => ['nullable', 'integer', 'min:0', 'max:999999999999'],
        ], [
            'monthly_budget.integer' => 'Batas harus berupa angka bulat tanpa titik atau koma.',
            'monthly_budget.min' => 'Batas tidak boleh negatif.',
        ]);

        $user = $request->user();
        $user->monthly_budget = ($data['monthly_budget'] ?? null) ?: null;
        $user->save();

        return back()->with('toast', $user->monthly_budget
            ? 'Batas pengeluaran bulanan disimpan.'
            : 'Batas pengeluaran bulanan dinonaktifkan.');
    }
}
