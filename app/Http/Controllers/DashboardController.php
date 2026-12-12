<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $user->ensureDefaultCategories();
        $now = now();

        $totalIncome = (int) $user->transactions()->where('type', 'income')->sum('amount');
        $totalExpense = (int) $user->transactions()->where('type', 'expense')->sum('amount');

        $thisMonth = fn () => $user->transactions()
            ->whereYear('transaction_date', $now->year)
            ->whereMonth('transaction_date', $now->month);

        $activeCategory = $request->query('category');

        $recent = $user->transactions()
            ->with('category')
            ->when($activeCategory, fn ($query) => $query->where('category_id', $activeCategory))
            ->latest('transaction_date')
            ->latest('id')
            ->limit(8)
            ->get();

        $greeting = match (true) {
            $now->hour < 11 => 'Selamat pagi',
            $now->hour < 15 => 'Selamat siang',
            $now->hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        return view('dashboard', [
            'greeting' => $greeting,
            'firstName' => Str::before($user->name, ' '),
            'balance' => $totalIncome - $totalExpense,
            'monthIncome' => (int) $thisMonth()->where('type', 'income')->sum('amount'),
            'monthExpense' => (int) $thisMonth()->where('type', 'expense')->sum('amount'),
            'monthLabel' => $now->locale('id')->translatedFormat('F Y'),
            'budget' => $user->monthly_budget,
            'categories' => $user->orderedCategories()->get(),
            'activeCategory' => $activeCategory,
            'recent' => $recent,
        ]);
    }
}
