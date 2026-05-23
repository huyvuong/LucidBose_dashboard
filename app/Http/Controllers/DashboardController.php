<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the main high-level dashboard.
     */
    public function index()
    {
        $totalProjects = Project::count();
        $totalTasks = Task::count();
        $completedTasks = Task::where('status', 'Completed')->count();
        $activeProjects = Project::where('status', 'Active')->count();

        // Calculate overall completion rate
        $completionRate = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        // Group tasks by status for breakdown chart
        $statusCounts = [
            'To Do' => Task::where('status', 'To Do')->count(),
            'In Progress' => Task::where('status', 'In Progress')->count(),
            'Review' => Task::where('status', 'Review')->count(),
            'Completed' => $completedTasks,
        ];

        // Tasks due soon (next 7 days, excluding Completed tasks)
        $upcomingTasks = Task::with('project')
            ->where('status', '!=', 'Completed')
            ->whereNotNull('due_date')
            ->where('due_date', '<=', Carbon::now()->addDays(7))
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();

        // Projects with task counts
        $projects = Project::withCount('tasks')->get();

        return view('dashboard', compact(
            'totalProjects',
            'totalTasks',
            'completedTasks',
            'activeProjects',
            'completionRate',
            'statusCounts',
            'upcomingTasks',
            'projects'
        ));
    }
}
