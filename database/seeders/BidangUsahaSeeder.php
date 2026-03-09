<?php

namespace Database\Seeders;

use App\Models\BidangUsaha;
use Illuminate\Database\Seeder;

class BidangUsahaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sectors = [
            // New categories should be listed here.
            // The provided instruction did not specify the new categories,
            // so this array is left as a placeholder or with its original content
            // if no specific new categories were given.
            'Politik',
            'Gaya Hidup',
            'Kuliner',
            'Game',
        ];

        foreach ($sectors as $sector) {
            BidangUsaha::firstOrCreate(['nama' => $sector]);
        }
    }
}
