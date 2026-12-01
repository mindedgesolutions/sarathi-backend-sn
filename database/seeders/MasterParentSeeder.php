<?php

namespace Database\Seeders;

use App\Models\SaMaster;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MasterParentSeeder extends Seeder
{
    public function run(): void
    {
        SaMaster::create([
            'is_parent' => 1,
            'name' => 'application status',
            'slug' => Str::slug('application status')
        ]);
        SaMaster::create([
            'is_parent' => 1,
            'name' => 'relationship',
            'slug' => Str::slug('relationship')
        ]);
        SaMaster::create([
            'is_parent' => 1,
            'name' => 'gender',
            'slug' => Str::slug('gender')
        ]);
        SaMaster::create([
            'is_parent' => 1,
            'name' => 'caste',
            'slug' => Str::slug('caste')
        ]);
        SaMaster::create([
            'is_parent' => 1,
            'name' => 'religion',
            'slug' => Str::slug('religion')
        ]);
        SaMaster::create([
            'is_parent' => 1,
            'name' => 'board',
            'slug' => Str::slug('board')
        ]);
    }
}
