<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            ['name' => 'ICT Office', 'category' => 'Administrative', 'description' => 'Information and Communications Technology Office'],
            ['name' => 'Registrar', 'category' => 'Administrative', 'description' => 'Office of the University Registrar'],
            ['name' => 'Accounting', 'category' => 'Administrative', 'description' => 'Accounting Office'],
            ['name' => 'College of Arts and Sciences', 'category' => 'Academic Units', 'description' => 'CAS Faculty Office'],
            ['name' => 'Computer Lab 1', 'category' => 'Computer Laboratories', 'description' => 'Main IT Programming Lab'],
        ];

        foreach ($units as $unit) {
            DB::table('units')->insert([
                'name' => $unit['name'],
                'category' => $unit['category'],
                'description' => $unit['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
