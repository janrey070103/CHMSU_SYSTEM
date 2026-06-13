<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = DB::table('roles')->where('name', 'Admin')->first();
        $ictUnit = DB::table('units')->where('name', 'ICT Office')->first();

        DB::table('users')->insert([
            'role_id' => $adminRole->id ?? 1,
            'unit_id' => $ictUnit->id ?? 1,
            'name' => 'ICT Admin',
            'email' => 'admin@chmsu.edu.ph',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
