<?php

return [
    'items' => [
        ['label' => 'Beranda', 'icon' => 'home', 'route' => 'dashboard', 'match' => ['dashboard']],
        ['label' => 'Transaksi', 'icon' => 'receipt_long', 'route' => 'transactions.index', 'match' => ['transactions.*']],
        ['label' => 'Profil', 'icon' => 'person', 'route' => 'account.show', 'match' => ['account.*', 'profile.*', 'user-password.*', 'appearance.*', 'two-factor.*']],
    ],
];