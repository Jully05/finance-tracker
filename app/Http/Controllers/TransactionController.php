<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $user->ensureDefaultCategories();

        $type = in_array($request->query('type'), ['income', 'expense'], true) ? $request->query('type') : null;
        $categoryId = $request->query('category');

        $transactions = $user->transactions()
            ->with('category')
            ->when($type, fn ($query) => $query->where('type', $type))
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->latest('transaction_date')
            ->latest('id')
            ->simplePaginate(20)
            ->withQueryString();

        $groups = $transactions->getCollection()
            ->groupBy(fn ($transaction) => $transaction->transaction_date->toDateString())
            ->map(function ($items) {
                $date = $items->first()->transaction_date->copy()->locale('id');

                return [
                    'label' => $date->isToday() ? 'Hari ini' : ($date->isYesterday() ? 'Kemarin' : $date->translatedFormat('j F Y')),
                    'items' => $items,
                ];
            });

        return view('transactions.index', [
            'transactions' => $transactions,
            'groups' => $groups,
            'type' => $type,
            'activeCategory' => $categoryId,
            'categories' => $user->orderedCategories()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $request->user()->transactions()->create($data);

        return back()->with('toast', $this->label($data['type']).' berhasil dicatat.');
    }

    public function update(Request $request, Transaction $transaction)
    {
        abort_unless($transaction->user_id === $request->user()->id, 404);

        $transaction->update($this->validated($request));

        return back()->with('toast', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Request $request, Transaction $transaction)
    {
        abort_unless($transaction->user_id === $request->user()->id, 404);

        $transaction->delete();

        return back()->with('toast', 'Transaksi dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'amount' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'category_id' => [
                Rule::requiredIf($request->input('type') === 'expense'),
                'nullable',
                Rule::exists('categories', 'id')->where('user_id', $request->user()->id),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'transaction_date' => ['required', 'date'],
        ]);

        if ($data['type'] === 'income') {
            $data['category_id'] = null;
        }

        return $data;
    }

    private function label(string $type): string
    {
        return $type === 'income' ? 'Pemasukan' : 'Pengeluaran';
    }
}
