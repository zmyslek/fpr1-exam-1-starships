<?php

namespace Database\Seeders;

use App\Models\Holodeck;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HolodeckSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Holodeck::factory()->count(10)->create();
    }
}
