<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\License;

class LicenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        License::create ( [ 
            'product_id' =>1,
            'license_key' => 'AAA-1'
        ]);
        License::create ( [ 
            'product_id' =>1,
            'license_key' => 'BBB-2'
        ]);
    }
}
