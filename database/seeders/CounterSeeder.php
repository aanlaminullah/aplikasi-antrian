<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Counter;

class CounterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data loket yang ingin dibuat
        $totalLoket = 5;

        for ($i = 1; $i <= $totalLoket; $i++) {
            Counter::updateOrCreate(
                ['counter_number' => $i], // Cek jika nomor loket sudah ada
                ['status' => 'closed']    // Set status default ke closed
            );
        }
    }
}
