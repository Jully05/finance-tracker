<?php

return [
    'items' => [
        ['label' => 'Beranda', 'icon' => 'home', 'route' => 'dashboard', 'match' => ['dashboard']],
        ['label' => 'Pemasukan', 'icon' => 'south_west', 'route' => 'incomes.index', 'match' => ['incomes.*']],
        ['label' => 'Pengeluaran', 'icon' => 'north_east', 'route' => 'expenses.index', 'match' => ['expenses.*']],
        ['label' => 'Profil', 'icon' => 'person', 'route' => 'profile.edit', 'match' => ['profile.*', 'user-password.*', 'appearance.*', 'two-factor.*']],
    ],

    // Tujuan tombol "+" (sementara, nanti diganti jadi sheet tambah transaksi)
    'add_route' => 'expenses.index',
];