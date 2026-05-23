@extends('layouts.app')

@section('title', 'LucidBose Dashboard - Overview')

@section('content')
<div class="header-wrapper">
    <div>
        <h1 class="page-title">Overview</h1>
        <p class="page-subtitle">Welcome back, Demo User. Here is your workspace status today.</p>
    </div>
    <div>
        <a href="{{ route('projects.index') }}" class="btn-premium">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
            <span>Manage Projects</span>
        </a>
    </div>
</div>

<!-- Statistical Metrics Row -->
<div class="stats-grid">
    <!-- Card 1: Active Projects -->
    <div class="card-premium stat-card">
        <div class="stat-header">
            <span>ACTIVE PROJECTS</span>
            <div class="stat-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
            </div>
        </div>
        <div class="stat-value">{{ $activeProjects }}</div>
        <div class="page-subtitle">out of {{ $totalProjects }} total</div>
    </div>

    <!-- Card 2: Total Tasks -->
    <div class="card-premium stat-card">
        <div class="stat-header">
            <span>TOTAL TASKS</span>
            <div class="stat-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            </div>
        </div>
        <div class="stat-value">{{ $totalTasks }}</div>
        <div class="page-subtitle">assigned in projects</div>
    </div>

    <!-- Card 3: Completed Tasks -->
    <div class="card-premium stat-card">
        <div class="stat-header">
            <span>COMPLETED TASKS</span>
            <div class="stat-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </div>
        </div>
        <div class="stat-value">{{ $completedTasks }}</div>
        <div class="page-subtitle">marked as completed</div>
    </div>

    <!-- Card 4: Global Progress -->
    <div class="card-premium stat-card">
        <div class="stat-header">
            <span>GLOBAL COMPLETION</span>
            <div class="stat-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ec4899" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
        </div>
        <div class="stat-value">{{ $completionRate }}%</div>
        <div class="progress-container">
            <div class="progress-bar" style="width: {{ $completionRate }}%"></div>
        </div>
    </div>
</div>

<!-- Main Analytics Layout -->
<div class="analytics-grid">
    <!-- Col 1: Tasks breakdown -->
    <div class="card-premium">
        <h2 class="modal-title" style="margin-bottom: 1.5rem;">Task Distribution Breakdown</h2>
        
        <div style="display: flex; flex-direction: column; gap: 1.25rem;">
            <!-- To Do Progress Line -->
            <div>
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.5rem;">
                    <span style="display: flex; align-items: center; gap: 0.5rem; font-weight: 500;">
                        <span class="column-indicator indicator-todo"></span>
                        To Do
                    </span>
                    <span style="font-weight: 600; color: var(--text-secondary);">{{ $statusCounts['To Do'] }} tasks</span>
                </div>
                <div class="progress-container" style="height: 8px;">
                    <div class="progress-bar" style="width: {{ $totalTasks > 0 ? ($statusCounts['To Do'] / $totalTasks) * 100 : 0 }}%; background: var(--todo);"></div>
                </div>
            </div>

            <!-- In Progress Progress Line -->
            <div>
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.5rem;">
                    <span style="display: flex; align-items: center; gap: 0.5rem; font-weight: 500;">
                        <span class="column-indicator indicator-progress"></span>
                        In Progress
                    </span>
                    <span style="font-weight: 600; color: var(--text-secondary);">{{ $statusCounts['In Progress'] }} tasks</span>
                </div>
                <div class="progress-container" style="height: 8px;">
                    <div class="progress-bar" style="width: {{ $totalTasks > 0 ? ($statusCounts['In Progress'] / $totalTasks) * 100 : 0 }}%; background: var(--progress);"></div>
                </div>
            </div>

            <!-- Review Progress Line -->
            <div>
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.5rem;">
                    <span style="display: flex; align-items: center; gap: 0.5rem; font-weight: 500;">
                        <span class="column-indicator indicator-review"></span>
                        Review
                    </span>
                    <span style="font-weight: 600; color: var(--text-secondary);">{{ $statusCounts['Review'] }} tasks</span>
                </div>
                <div class="progress-container" style="height: 8px;">
                    <div class="progress-bar" style="width: {{ $totalTasks > 0 ? ($statusCounts['Review'] / $totalTasks) * 100 : 0 }}%; background: var(--review);"></div>
                </div>
            </div>

            <!-- Completed Progress Line -->
            <div>
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.5rem;">
                    <span style="display: flex; align-items: center; gap: 0.5rem; font-weight: 500;">
                        <span class="column-indicator indicator-completed"></span>
                        Completed
                    </span>
                    <span style="font-weight: 600; color: var(--text-secondary);">{{ $statusCounts['Completed'] }} tasks</span>
                </div>
                <div class="progress-container" style="height: 8px;">
                    <div class="progress-bar" style="width: {{ $totalTasks > 0 ? ($statusCounts['Completed'] / $totalTasks) * 100 : 0 }}%; background: var(--completed);"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Col 2: Upcoming Deadlines -->
    <div class="card-premium">
        <h2 class="modal-title" style="margin-bottom: 1.5rem;">Due this week</h2>
        
        @if($upcomingTasks->count() > 0)
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @foreach($upcomingTasks as $task)
                    <div style="background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-color); border-radius: 12px; padding: 0.85rem 1rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.25rem;">
                            <span class="badge-priority priority-{{ strtolower($task->priority) }}">{{ $task->priority }}</span>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">{{ $task->due_date->format('M d') }}</span>
                        </div>
                        <h4 style="font-size: 0.88rem; font-weight: 600; margin-bottom: 0.25rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $task->title }}</h4>
                        <span style="font-size: 0.75rem; color: var(--text-secondary); display: flex; align-items: center; gap: 0.35rem;">
                            <span style="width: 8px; height: 8px; border-radius: 2px; background: {{ $task->project->color }}; display: inline-block;"></span>
                            {{ $task->project->name }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align: center; padding: 2rem 0; color: var(--text-secondary);">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 0.5rem;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                <p style="font-size: 0.85rem;">No tasks due in the next 7 days.</p>
            </div>
        @endif
    </div>
</div>

<!-- Project Overview Row -->
<div>
    <h2 class="page-title" style="font-size: 1.5rem; margin-bottom: 1rem;">Project Statuses</h2>
    <div class="projects-grid" style="margin-top: 0;">
        @foreach($projects->take(3) as $project)
            <div class="card-premium" style="display: flex; flex-direction: column; justify-content: space-between; min-height: 180px;">
                <div>
                    <div class="project-card-header">
                        <a href="{{ route('projects.show', $project->id) }}" class="project-title">{{ $project->name }}</a>
                        <div class="project-color-badge" style="--project-color: {{ $project->color }}; background-color: {{ $project->color }};"></div>
                    </div>
                    <p class="project-description">{{ $project->description }}</p>
                </div>
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.75rem; margin-bottom: 0.4rem; color: var(--text-secondary);">
                        <span>Task Completion</span>
                        <span style="font-weight: 600;">{{ $project->completion_percentage }}%</span>
                    </div>
                    <div class="progress-container">
                        <div class="progress-bar" style="width: {{ $project->completion_percentage }}%; background: linear-gradient(to right, {{ $project->color }}, #ffffff);"></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
