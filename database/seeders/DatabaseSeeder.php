<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\DetailPesanan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Pelanggan::create([
            'nama' => 'Faiz Syafiq Nabily',
            'alamat' => 'Bandung',
            'email' => 'faiz@gmail.com',
            'no_telepon' => '0812345678',
        ]);

        Produk::create([
            'nama' => 'Kamera Canon',
            'harga' => 2500000,
            'stok' => 5,
            'deskripsi' => 'Kamera DSLR berkualitas tinggi',
        ]);

        Pesanan::create([
            'tanggal_pesanan' => '2025-10-31',
            'pelanggan_id' => 1,
            'total_harga' => 5000000,
            'status' => 'diproses',
        ]);

        DetailPesanan::create([
            'pesanan_id' => 1,
            'produk_id' => 1,
            'jumlah' => 2,
            'harga_satuan' => 2500000,
            'subtotal' => 5000000,
        ]);
    }
}