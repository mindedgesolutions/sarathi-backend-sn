<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Souvik Nag (State)',
            'email' => 'souvik_state@test.com',
            'password' => bcrypt('password'),
        ])->assignRole('state');

        User::create([
            'name' => 'Souvik Nag (Block)',
            'email' => 'souvik_block@test.com',
            'password' => bcrypt('password'),
        ])->assignRole('block');

        User::create([
            'name' => 'Souvik Nag (School)',
            'email' => 'souvik_school@test.com',
            'password' => bcrypt('password'),
        ])->assignRole('school');

        User::create([
            'name' => 'Souvik Nag (Vendor)',
            'email' => 'souvik_vendor@test.com',
            'password' => bcrypt('password'),
        ])->assignRole('vendor');
    }
}
