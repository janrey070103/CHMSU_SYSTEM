<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            ['campus' => 'Talisay (Main)', 'building' => 'Admin Building', 'room' => 'ICT Office Rm 101'],
            ['campus' => 'Talisay (Main)', 'building' => 'Admin Building', 'room' => 'Registrar Window 1'],
            ['campus' => 'Talisay (Main)', 'building' => 'CICS Building', 'room' => 'Computer Lab 1'],
            ['campus' => 'Alijis', 'building' => 'Academic Bldg 1', 'room' => 'Faculty Rm 205'],
        ];

        foreach ($locations as $loc) {
            DB::table('locations')->insert([
                'campus' => $loc['campus'],
                'building' => $loc['building'],
                'room' => $loc['room'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
