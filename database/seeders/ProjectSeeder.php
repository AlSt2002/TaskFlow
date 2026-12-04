<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::firstOrCreate(['name' => 'Website Redesign']);
        Project::firstOrCreate(['name' => 'Mobile App Development']);
        Project::firstOrCreate(['name' => 'Marketing Website']);
    }
}
