<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\Product::insert([
        [
            'name' => 'Kebaya Anggun',
            'image' => 'uploads/products/anggun.jpg',
            'price' => 1250000,
            'description' => 'Desain klasik dengan sentuhan modern.',
        ],
        [
            'name' => 'Kebaya Klasik',
            'image' => 'uploads/products/klasik.jpg',
            'price' => 1500000,
            'description' => 'Cocok untuk acara formal dan pesta adat.',
        ],
    ]);
}

}
