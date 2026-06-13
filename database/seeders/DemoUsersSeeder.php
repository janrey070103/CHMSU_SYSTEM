<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ojtRole = DB::table('roles')->where('name', 'OJT')->first();
        $requesterRole = DB::table('roles')->where('name', 'Requester')->first();
        $ictUnit = DB::table('units')->where('name', 'ICT Office')->first();
        $casUnit = DB::table('units')->where('name', 'College of Arts and Sciences')->first();

        DB::table('users')->insert([
            [
                'role_id' => $ojtRole->id ?? 2,
                'unit_id' => $ictUnit->id ?? 1,
                'name' => 'Student Assistant (OJT)',
                'email' => 'ojt@chmsu.edu.ph',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'role_id' => $requesterRole->id ?? 3,
                'unit_id' => $casUnit->id ?? 4,
                'name' => 'CAS Department',
                'email' => 'department@chmsu.edu.ph',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
