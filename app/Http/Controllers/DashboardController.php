<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $now = now();

        $totalIncome = (int) $user->transactions()->where('type', 'income')->sum('amount');
        $totalExpense = (int) $user->transactions()->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $thisMonth = fn () => $user->transactions()
            ->whereYear('transaction_date', $now->year)
            ->whereMonth('transaction_date', $now->month);

        $monthIncome = (int) $thisMonth()->where('type', 'income')->sum('amount');
        $monthExpense = (int) $thisMonth()->where('type', 'expense')->sum('amount');

        $byCategory = $thisMonth()
            ->where('type', 'expense')
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->with('category')
            ->orderByDesc('total')
            ->get();

        $recent = $user->transactions()
            ->with('category')
            ->latest('transaction_date')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'balance' => $balance,
            'monthIncome' => $monthIncome,
            'monthExpense' => $monthExpense,
            'byCategory' => $byCategory,
            'recent' => $recent,
            'monthLabel' => $now->format('F Y'),
        ]);
    }
}