<?php

namespace App\Http\Controllers;

use Carbon\CarbonInterface;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    private const CATEGORY_COLORS = [
        'makan' => '#F97316',
        'minum' => '#EC4899',
        'belanja' => '#8B5CF6',
        'transport' => '#0EA5E9',
        'tagihan' => '#14B8A6',
        'hiburan' => '#EAB308',
        'lainnya' => '#94A3B8',
    ];

    private const FALLBACK_COLORS = ['#22C55E', '#EF4444', '#6366F1', '#F59E0B', '#06B6D4', '#D946EF'];

    public function index(Request $request)
    {
        $user = $request->user();
        $period = in_array($request->query('period'), ['week', 'month', 'year'], true)
            ? $request->query('period')
            : 'month';
        $offset = min(0, (int) $request->query('offset', 0));

        $today = now()->locale('id');

        $start = match ($period) {
            'week' => $today->copy()->startOfWeek(CarbonInterface::MONDAY)->addWeeks($offset),
            'month' => $today->copy()->startOfMonth()->addMonthsNoOverflow($offset),
            'year' => $today->copy()->startOfYear()->addYears($offset),
        };
        $end = match ($period) {
            'week' => $start->copy()->endOfWeek(CarbonInterface::SUNDAY),
            'month' => $start->copy()->endOfMonth(),
            'year' => $start->copy()->endOfYear(),
        };
        $label = match ($period) {
            'week' => $start->translatedFormat('j M').' – '.$end->translatedFormat('j M Y'),
            'month' => $start->translatedFormat('F Y'),
            'year' => $start->format('Y'),
        };

        $range = [$start->toDateString(), $end->toDateString()];

        $expenses = $user->transactions()
            ->where('type', 'expense')
            ->whereBetween('transaction_date', $range)
            ->get(['category_id', 'amount', 'transaction_date']);

        $totalExpense = (int) $expenses->sum('amount');
        $totalIncome = (int) $user->transactions()
            ->where('type', 'income')
            ->whereBetween('transaction_date', $range)
            ->sum('amount');

        // Rincian per kategori (grafik donat)
        $categories = $user->categories()->get()->keyBy('id');
        $fallbackIndex = 0;

        $breakdown = $expenses->groupBy('category_id')
            ->map(fn ($items, $id) => ['id' => $id ?: null, 'total' => (int) $items->sum('amount')])
            ->sortByDesc('total')
            ->values()
            ->map(function ($row) use ($categories, $totalExpense, &$fallbackIndex) {
                $category = $row['id'] ? $categories->get($row['id']) : null;
                $name = $category?->name ?? 'Tanpa kategori';
                $color = self::CATEGORY_COLORS[strtolower($name)]
                    ?? self::FALLBACK_COLORS[$fallbackIndex++ % count(self::FALLBACK_COLORS)];
                $share = $totalExpense > 0 ? $row['total'] / $totalExpense * 100 : 0;

                return [
                    'name' => $name,
                    'total' => $row['total'],
                    'share' => round($share, 2),
                    'percent' => (int) round($share),
                    'color' => $color,
                ];
            });

        // Grafik batang
        if ($period === 'week') {
            $dayNames = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
            $bars = [];
            foreach ($dayNames as $i => $dayName) {
                $date = $start->copy()->addDays($i)->toDateString();
                $bars[] = [
                    'label' => $dayName,
                    'value' => (int) $expenses
                        ->filter(fn ($t) => $t->transaction_date->toDateString() === $date)
                        ->sum('amount'),
                ];
            }
            $totalUnits = 7;
            $unitLabel = 'hari';
            $elapsed = $offset === 0 ? $today->dayOfWeekIso : $totalUnits;
            $chartTitle = 'Rincian harian';
        } elseif ($period === 'month') {
            $labels = ['1–7', '8–14', '15–21', '22–akhir'];
            $sums = array_fill(0, 4, 0);
            foreach ($expenses as $t) {
                $sums[min(3, intdiv($t->transaction_date->day - 1, 7))] += $t->amount;
            }
            $bars = array_map(fn ($l, $v) => ['label' => $l, 'value' => (int) $v], $labels, $sums);
            $totalUnits = $start->daysInMonth;
            $unitLabel = 'hari';
            $elapsed = $offset === 0 ? $today->day : $totalUnits;
            $chartTitle = 'Rincian mingguan';
        } else {
            $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $sums = array_fill(0, 12, 0);
            foreach ($expenses as $t) {
                $sums[$t->transaction_date->month - 1] += $t->amount;
            }
            $bars = array_map(fn ($l, $v) => ['label' => $l, 'value' => (int) $v], $monthNames, $sums);
            $totalUnits = 12;
            $unitLabel = 'bulan';
            $elapsed = $offset === 0 ? $today->month : $totalUnits;
            $chartTitle = 'Rincian bulanan';
        }

        $maxBar = max(array_column($bars, 'value'));
        $peak = $maxBar > 0 ? collect($bars)->sortByDesc('value')->first() : null;
        $average = $elapsed > 0 ? (int) round($totalExpense / $elapsed) : 0;

        return view('analytics.index', compact(
            'period', 'offset', 'label', 'totalExpense', 'totalIncome',
            'breakdown', 'bars', 'maxBar', 'peak', 'average', 'unitLabel', 'chartTitle',
        ));
    }
}
