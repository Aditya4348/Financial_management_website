<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\transaksi;

class Akulasi extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        transaksi::create([
            'user_id' => 6,
            'jenis_transaksi' => 'masuk',
            'jumlah' => 500000,
            'tanggal_transaksi' => '2025-04-01',
            'deskripsi' => 'Pembayaran SPP April',
        ]);

        transaksi::create([
            'user_id' => 6,
            'jenis_transaksi' => 'keluar',
            'jumlah' => 250000,
            'tanggal_transaksi' => '2025-04-03',
            'deskripsi' => 'Pembelian alat tulis',
        ]);

        transaksi::create([
            'user_id' => 6,
            'jenis_transaksi' => 'masuk',
            'jumlah' => 750000,
            'tanggal_transaksi' => '2025-04-05',
            'deskripsi' => 'Donasi orang tua siswa',
        ]);
    }
}
