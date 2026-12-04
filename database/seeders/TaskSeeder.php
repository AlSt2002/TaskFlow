<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            'Website Redesign' => [
                'Create wireframes',
                'Design homepage',
                'Implement responsive layout',
                'Add contact page',
            ],

            'Mobile App Development' => [
                'Set up project structure',
                'Implement authentication',
                'Create dashboard',
                'Connect API endpoints',
            ],

            'Marketing Website' => [
                'Create landing page',
                'Write website content',
                'Optimize SEO',
                'Add analytics',
            ],
        ];

        foreach ($projects as $projectName => $tasks) {
            $project = Project::where('name', $projectName)->firstOrFail();

            foreach ($tasks as $index => $taskName) {
                $project->tasks()->updateOrCreate(
                    ['name' => $taskName],
                    ['priority' => $index + 1]
                );
            }
        }
    }
}
