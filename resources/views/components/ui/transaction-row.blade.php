@props(['transaction', 'showDate' => true])
@php
    $isIncome = $transaction->type === 'income';
    $title = $transaction->description
        ?: ($isIncome ? 'Pemasukan' : ($transaction->category?->name ?? 'Pengeluaran'));
    $date = $transaction->transaction_date;
    $dateLabel = $date->isToday() ? 'Hari ini' : ($date->isYesterday() ? 'Kemarin' : $date->copy()->locale('id')->translatedFormat('j M Y'));
    $subtitle = $showDate ? $dateLabel : ($isIncome ? 'Pemasukan' : ($transaction->category?->name ?? 'Tanpa kategori'));
    $payload = [
        'id' => $transaction->id,
        'type' => $transaction->type,
        'amount' => $transaction->amount,
        'category_id' => $transaction->category_id,
        'category_name' => $transaction->category?->name,
        'description' => $transaction->description,
        'transaction_date' => $date->toDateString(),
    ];
@endphp
<button type="button"
    onclick="window.dispatchEvent(new CustomEvent('open-transaction-sheet', { detail: { transaction: @js($payload) } }))"
    {{ $attributes->class('flex w-full items-center gap-3 py-3 text-start transition active:opacity-70') }}>
    <x-ui.category-icon :name="$transaction->category?->name" :icon="$transaction->category?->icon" :income="$isIncome" />
    <span class="min-w-0 flex-1">
        <span class="block type-title-md truncate text-on-surface">{{ $title }}</span>
        <span class="block type-label-md text-on-surface-variant">{{ $subtitle }}</span>
    </span>
    <x-ui.amount :value="$transaction->amount" :sign="true" :type="$transaction->type" class="type-title-md" />
</button>