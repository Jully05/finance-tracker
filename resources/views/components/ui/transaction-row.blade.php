@props(['transaction'])
@php
    $isIncome = $transaction->type === 'income';
    $title = $transaction->description
        ?: ($isIncome ? 'Pemasukan' : ($transaction->category?->name ?? 'Pengeluaran'));
    $date = $transaction->transaction_date;
    $subtitle = $date->isToday() ? 'Hari ini' : ($date->isYesterday() ? 'Kemarin' : $date->locale('id')->translatedFormat('d M Y'));
@endphp
<div {{ $attributes->class('flex items-center gap-3 py-3') }}>
    <x-ui.category-icon :name="$transaction->category?->name" :icon="$transaction->category?->icon" :income="$isIncome" />
    <div class="min-w-0 flex-1">
        <p class="type-title-md truncate text-on-surface">{{ $title }}</p>
        <p class="type-label-md text-on-surface-variant">{{ $subtitle }}</p>
    </div>
    <x-ui.amount :value="$transaction->amount" :sign="true" :type="$transaction->type" class="type-title-md" />
</div>