<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Menghapus data lama agar tidak dobel
        Product::truncate();

        // Mengisi data produk baru
        Product::create([
            'name' => 'Saxophone Alto Modern 2026',
            'brand' => 'Yamaha',
            'price' => 15000000,
            'category' => 'Wind',
            'image_url' => 'gambar2.jpg',
            'description' => 'Saksofon premium dengan finish gold lacquer untuk nada yang jernih.'
        ]);

        Product::create([
            'name' => 'Gitar Elektrik Stratocaster',
            'brand' => 'Fender',
            'price' => 22000000,
            'category' => 'Guitar',
            'image_url' => 'gambar1.jpg',
            'description' => 'Gitar ikonik dengan karakter suara yang sangat versatil.'
        ]);
        
        $this->command->info('Data produk berhasil masuk ke MySQL!');
    }
}