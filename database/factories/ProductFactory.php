<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $produkNama = [
            'Keripik Pisang',
            'Kopi Arabika',
            'Batik Lokal',
            'Tas Anyaman',
            'Dompet Kulit',
            'Sambal Rumahan',
            'Kue Kering',
            'Madu Hutan',
            'Kerajinan Kayu',
            'Kaos Sablon',
            'Emping Melinjo',
            'Dodol Durian',
            'Kerupuk Udang',
            'Sirup Rosella',
            'Manisan Salak',
            'Abon Sapi',
            'Keripik Tempe',
            'Serundeng',
            'Rendang Kemasan',
            'Kacang Oven'
        ];

        $kategori = [
            'Makanan',
            'Minuman',
            'Kerajinan',
            'Fashion',
            'Aksesoris'
        ];

        return [
            'id_produk' => 'PRD' . str_pad(fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'gambar' => 'products/default.jpg',
            'nama_produk' => fake()->randomElement($produkNama) . ' ' . fake()->randomElement(['Premium', 'Original', 'Spesial', 'Istimewa', 'Pilihan']),
            'kategori' => fake()->randomElement($kategori),
            'harga' => fake()->randomFloat(2, 10000, 500000),
            'deskripsi' => fake()->paragraph(3)
        ];
    }
}
