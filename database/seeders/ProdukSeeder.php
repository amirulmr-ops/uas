<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('produk')->insert([
            [
                'nama_produk' => 'Bakso Urat',
                'harga' => 15000,
                'deskripsi' => 'Bakso urat jumbo',
                'kategori_id' => 1,
                'status' => 'tersedia'
            ],
        ]);
    }
}
