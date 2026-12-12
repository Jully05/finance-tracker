<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026); // hasil selalu sama setiap dijalankan

        $user = User::firstOrNew(['email' => 'demo@fincker.test']);
        $user->name = 'Demo User';
        $user->password = Hash::make('password');
        $user->email_verified_at = now();
        $user->monthly_budget = 4500000;
        $user->save();

        // Jalankan ulang aman: data demo lama diganti
        $user->transactions()->delete();
        $user->categories()->delete();

        $icons = [
            'Makan' => 'restaurant',
            'Minum' => 'local_cafe',
            'Belanja' => 'shopping_bag',
            'Transport' => 'directions_subway',
            'Tagihan' => 'receipt_long',
            'Hiburan' => 'celebration',
            'Lainnya' => 'more_horiz',
        ];

        $category = [];
        foreach ($icons as $name => $icon) {
            $category[$name] = $user->categories()->create(['name' => $name, 'icon' => $icon])->id;
        }

        $rows = [];
        $add = function (string $date, string $type, int $amount, string $description, ?string $cat = null) use (&$rows, $user, $category) {
            $rows[] = [
                'user_id' => $user->id,
                'category_id' => $cat ? $category[$cat] : null,
                'type' => $type,
                'amount' => $amount,
                'description' => $description,
                'transaction_date' => $date,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        };

        $pick = fn (array $items) => $items[mt_rand(0, count($items) - 1)];
        $money = fn (int $min, int $max) => (int) (round(mt_rand($min, $max) / 500) * 500);
        $chance = fn (int $percent) => mt_rand(1, 100) <= $percent;

        for ($i = 89; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $date = $day->toDateString();

            if ($day->day === 1) {
                $add($date, 'income', 6500000, 'Gaji bulanan');
            }
            if ($day->day === 5) {
                $add($date, 'expense', $money(250000, 400000), 'Tagihan listrik', 'Tagihan');
                $add($date, 'expense', 350000, 'Internet rumah', 'Tagihan');
            }
            if ($day->day === 12) {
                $add($date, 'expense', 54000, 'Langganan streaming', 'Hiburan');
            }
            if ($chance(4)) {
                $add($date, 'income', $money(750000, 1500000), 'Proyek freelance');
            }

            $add($date, 'expense', $money(15000, 45000), $pick(['Sarapan', 'Makan siang', 'Makan siang kantor']), 'Makan');
            if ($chance(70)) {
                $add($date, 'expense', $money(20000, 60000), $pick(['Makan malam', 'Nasi goreng', 'Ayam geprek']), 'Makan');
            }
            if ($chance(60)) {
                $add($date, 'expense', $money(8000, 35000), $pick(['Kopi', 'Es teh', 'Boba']), 'Minum');
            }
            if ($chance(50)) {
                $add($date, 'expense', $money(10000, 40000), $pick(['Ojek online', 'Tiket KRL', 'Parkir']), 'Transport');
            }
            if ($chance(15)) {
                $add($date, 'expense', $money(50000, 450000), $pick(['Belanja bulanan', 'Belanja online', 'Alat tulis']), 'Belanja');
            }
            if ($day->isWeekend() && $chance(30)) {
                $add($date, 'expense', $money(50000, 150000), $pick(['Nonton bioskop', 'Jalan-jalan', 'Main game']), 'Hiburan');
            }
            if ($chance(6)) {
                $add($date, 'expense', $money(20000, 100000), $pick(['Donasi', 'Cukur rambut', 'Fotokopi']), 'Lainnya');
            }
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            Transaction::insert($chunk);
        }
    }
}
