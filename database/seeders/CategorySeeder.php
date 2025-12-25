<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kategori A: Customer Service
        Category::create([
            'name' => 'Customer Service',
            'code' => 'A',
        ]);

        // Kategori B: Teller / Pembayaran
        Category::create([
            'name' => 'Teller',
            'code' => 'B',
        ]);
    }
}
