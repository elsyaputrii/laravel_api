<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['nama' => 'TV Samsung 43"', 'deskripsi' => 'Smart TV 4K UHD', 'foto' => 'tv.jpg', 'harga' => 4500000],
            ['nama' => 'Kulkas LG 2 Pintu', 'deskripsi' => 'Inverter Linear', 'foto' => 'kulkas.jpg', 'harga' => 3500000],
            ['nama' => 'AC Daikin 1PK', 'deskripsi' => 'Low Watt', 'foto' => 'ac.jpg', 'harga' => 3200000],
            ['nama' => 'Mesin Cuci Panasonic', 'deskripsi' => 'Front Loading', 'foto' => 'mesincuci.jpg', 'harga' => 4000000],
            ['nama' => 'Microwave Sharp', 'deskripsi' => '20 Liter', 'foto' => 'microwave.jpg', 'harga' => 1800000],
            ['nama' => 'Rice Cooker Miyako', 'deskripsi' => '1.8 Liter', 'foto' => 'ricecooker.jpg', 'harga' => 500000],
            ['nama' => 'Blender Philips', 'deskripsi' => '500W', 'foto' => 'blender.jpg', 'harga' => 750000],
            ['nama' => 'Setrika Uph', 'deskripsi' => 'Steam', 'foto' => 'setrika.jpg', 'harga' => 350000],
            ['nama' => 'Kipas Angin Miyako', 'deskripsi' => 'Stand Fan', 'foto' => 'kipas.jpg', 'harga' => 450000],
            ['nama' => 'Dispenser Aqua', 'deskripsi' => 'Galon Bawah', 'foto' => 'dispenser.jpg', 'harga' => 1200000],
        ];

        foreach ($products as $product) {
            DB::table('tblproducts')->insert($product);
        }
    }
}