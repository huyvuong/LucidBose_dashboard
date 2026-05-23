<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create a default test user
        User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@lucidbose.com',
            'password' => bcrypt('password'),
        ]);

        // 2. Create Projects
        $project1 = Project::create([
            'name' => 'LucidBose Web App',
            'description' => 'Designing and developing the next-generation project and task management dashboard with rich glassmorphism aesthetics.',
            'color' => '#818cf8', // Indigo
            'status' => 'Active',
        ]);

        $project2 = Project::create([
            'name' => 'Mobile App Redesign',
            'description' => 'Overhauling the companion iOS and Android applications to support real-time task transitions and offline storage sync.',
            'color' => '#ec4899', // Pink
            'status' => 'Active',
        ]);

        $project3 = Project::create([
            'name' => 'Marketing Campaign',
            'description' => 'Drafting core copy, producing promotional graphic assets, and launching the multi-channel social media teaser campaign.',
            'color' => '#34d399', // Emerald
            'status' => 'Active',
        ]);

        // 3. Create Tasks for Project 1 (LucidBose Web App)
        Task::create([
            'project_id' => $project1->id,
            'title' => 'Design Dark Theme Interface',
            'description' => 'Implement fluid layouts, HSL color variables, and premium glassmorphic UI components with subtle neon accent lines.',
            'status' => 'Completed',
            'priority' => 'High',
            'due_date' => Carbon::now()->addDays(2),
        ]);

        Task::create([
            'project_id' => $project1->id,
            'title' => 'Implement Eloquent Relationships',
            'description' => 'Establish robust relationships between Projects and Tasks with custom accessors to retrieve completion stats instantly.',
            'status' => 'Completed',
            'priority' => 'Medium',
            'due_date' => Carbon::now()->addDays(3),
        ]);

        Task::create([
            'project_id' => $project1->id,
            'title' => 'Integrate SQLite Database',
            'description' => 'Create robust database schema migrations, and write clean models to support robust data durability with SQLite.',
            'status' => 'In Progress',
            'priority' => 'High',
            'due_date' => Carbon::now()->addDays(5),
        ]);

        Task::create([
            'project_id' => $project1->id,
            'title' => 'Refine Drag-and-Drop Kanban Board',
            'description' => 'Write smooth micro-animations for task card hover, pick-up, and drop transitions using custom JavaScript and vanilla CSS.',
            'status' => 'To Do',
            'priority' => 'Medium',
            'due_date' => Carbon::now()->addDays(7),
        ]);

        Task::create([
            'project_id' => $project1->id,
            'title' => 'Write Automated Verification Tests',
            'description' => 'Develop clean test suites to verify secure CSRF routing, form validation errors, and Fluent DB integrity constraints.',
            'status' => 'To Do',
            'priority' => 'Low',
            'due_date' => Carbon::now()->addDays(10),
        ]);

        // 4. Create Tasks for Project 2 (Mobile App Redesign)
        Task::create([
            'project_id' => $project2->id,
            'title' => 'Wireframe User Dashboard',
            'description' => 'Create basic low-fidelity wireframes detailing task progress charts, notifications panel, and active project quick toggles.',
            'status' => 'Completed',
            'priority' => 'High',
            'due_date' => Carbon::now()->addDays(1),
        ]);

        Task::create([
            'project_id' => $project2->id,
            'title' => 'Create Custom Micro-Animations',
            'description' => 'Design playful and smooth interaction states using CSS transforms and transition matrices for interactive checkmarks.',
            'status' => 'In Progress',
            'priority' => 'High',
            'due_date' => Carbon::now()->addDays(4),
        ]);

        Task::create([
            'project_id' => $project2->id,
            'title' => 'Secure OAuth Routing APIs',
            'description' => 'Establish encrypted API endpoint paths and implement token authorization flow under local authentication middleware.',
            'status' => 'To Do',
            'priority' => 'High',
            'due_date' => Carbon::now()->addDays(6),
        ]);

        Task::create([
            'project_id' => $project2->id,
            'title' => 'Build HSL Color Theme Switcher',
            'description' => 'Support dynamic runtime palette swaps on mobile clients by swapping root HSL color tokens on the user preferences page.',
            'status' => 'To Do',
            'priority' => 'Low',
            'due_date' => Carbon::now()->addDays(12),
        ]);

        // 5. Create Tasks for Project 3 (Marketing Campaign)
        Task::create([
            'project_id' => $project3->id,
            'title' => 'Draft Project Announcement Post',
            'description' => 'Write a compelling, professional, and exciting copy introducing LucidBose Dashboard capabilities and core architectural stack.',
            'status' => 'Completed',
            'priority' => 'Low',
            'due_date' => Carbon::now()->addDays(1),
        ]);

        Task::create([
            'project_id' => $project3->id,
            'title' => 'Design Promotional Banner Assets',
            'description' => 'Render visually gorgeous design assets displaying the glassmorphic dark-theme board UI using premium gradients.',
            'status' => 'Review',
            'priority' => 'Medium',
            'due_date' => Carbon::now()->addDays(3),
        ]);

        Task::create([
            'project_id' => $project3->id,
            'title' => 'Launch Social Media Teaser Campaign',
            'description' => 'Coordinate scheduled postings across primary channels with direct calls-to-action driving registrations to the demo site.',
            'status' => 'To Do',
            'priority' => 'Medium',
            'due_date' => Carbon::now()->addDays(8),
        ]);
    }
}
