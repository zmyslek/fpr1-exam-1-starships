<?php

namespace Database\Seeders;

use App\Models\Holodeck;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StarshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $holodeckSerials = Holodeck::query()->pluck('serial_no')->filter()->values();

        if ($holodeckSerials->isEmpty()) {
            return;
        }

        DB::table('starships')->insert([
            [
                'name' => 'USS Enterprise',
                'registry' => 'NCC-1701',
                'class' => 'Constitution',
                'crew_count' => 281,
                'active' => false,
                'holodeck_id' => $holodeckSerials[0],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'USS Enterprise',
                'registry' => 'NCC-1701-D',
                'class' => 'Galaxy',
                'crew_count' => 344,
                'active' => true,
                'holodeck_id' => $holodeckSerials[1 % $holodeckSerials->count()],
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'USS Discovery',
                'registry' => 'NCC-1031-A',
                'class' => 'Crossfield',
                'crew_count' => 178,
                'active' => true,
                'holodeck_id' => $holodeckSerials[2 % $holodeckSerials->count()],
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
