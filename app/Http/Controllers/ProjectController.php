<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of all projects.
     */
    public function index()
    {
        $projects = Project::withCount('tasks')->latest()->get();
        return view('projects.index', compact('projects'));
    }

    /**
     * Store a newly created project in the database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7', // Hex color like #ffffff
            'status' => 'nullable|string|in:Active,Completed,Archived',
        ]);

        Project::create($validated);

        return redirect()->back()->with('success', 'Project created successfully!');
    }

    /**
     * Display the specified project with its tasks formatted in a Kanban board.
     */
    public function show(Project $project)
    {
        // Load tasks and group by status
        $tasks = $project->tasks()->orderBy('due_date', 'asc')->get();

        $kanban = [
            'To Do' => $tasks->where('status', 'To Do'),
            'In Progress' => $tasks->where('status', 'In Progress'),
            'Review' => $tasks->where('status', 'Review'),
            'Completed' => $tasks->where('status', 'Completed'),
        ];

        return view('projects.show', compact('project', 'kanban'));
    }

    /**
     * Update the specified project in the database.
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'status' => 'required|string|in:Active,Completed,Archived',
        ]);

        $project->update($validated);

        return redirect()->back()->with('success', 'Project updated successfully!');
    }

    /**
     * Remove the specified project from the database.
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully!');
    }
}
