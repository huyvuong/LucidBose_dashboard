@extends('layouts.app')

@section('title', 'LucidBose Dashboard - Projects')

@section('content')
<div class="header-wrapper">
    <div>
        <h1 class="page-title">Projects</h1>
        <p class="page-subtitle">Organize and monitor all your high-priority projects.</p>
    </div>
    <div>
        <button class="btn-premium" onclick="openModal('addProjectModal')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>New Project</span>
        </button>
    </div>
</div>

<!-- Projects Grid -->
<div class="projects-grid">
    @forelse($projects as $project)
        <div class="card-premium" style="display: flex; flex-direction: column; justify-content: space-between; min-height: 220px;">
            <div>
                <div class="project-card-header">
                    <a href="{{ route('projects.show', $project->id) }}" class="project-title">{{ $project->name }}</a>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <div class="project-color-badge" style="--project-color: {{ $project->color }}; background-color: {{ $project->color }};"></div>
                        <!-- Delete Project Button -->
                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this project? All associated tasks will be removed.');" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-inline btn-delete" title="Delete Project">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
                <p class="project-description">{{ $project->description ?: 'No description provided.' }}</p>
            </div>
            <div>
                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.75rem; margin-bottom: 0.5rem; color: var(--text-secondary);">
                    <span>Tasks: <strong style="color: white;">{{ $project->tasks_count }}</strong></span>
                    <span>Status: <strong style="color: {{ $project->status === 'Active' ? 'var(--completed)' : 'var(--text-muted)' }};">{{ $project->status }}</strong></span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 0.75rem; margin-bottom: 0.4rem; color: var(--text-secondary);">
                    <span>Progress</span>
                    <span style="font-weight: 600; color: white;">{{ $project->completion_percentage }}%</span>
                </div>
                <div class="progress-container">
                    <div class="progress-bar" style="width: {{ $project->completion_percentage }}%; background: linear-gradient(to right, {{ $project->color }}, #ffffff);"></div>
                </div>
            </div>
        </div>
    @empty
        <div class="card-premium" style="grid-column: span 3; text-align: center; padding: 4rem 2rem;">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="var(--text-muted)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom: 1rem;"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
            <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem;">No projects yet</h3>
            <p style="color: var(--text-secondary); max-width: 400px; margin: 0 auto 1.5rem;">Create your first project to start organizing tasks on a Kanban board.</p>
            <button class="btn-premium" onclick="openModal('addProjectModal')" style="margin: 0 auto;">Create Project</button>
        </div>
    @endforelse
</div>

<!-- Add Project Modal -->
<div id="addProjectModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Create New Project</h3>
            <button class="modal-close" onclick="closeModal('addProjectModal')">&times;</button>
        </div>
        
        <form action="{{ route('projects.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="proj_name">Project Name <span style="color: #f87171;">*</span></label>
                <input type="text" id="proj_name" name="name" class="form-input" placeholder="e.g., Q3 Launch Strategy" required>
            </div>

            <div class="form-group">
                <label for="proj_description">Description</label>
                <textarea id="proj_description" name="description" class="form-input" style="min-height: 80px; resize: vertical;" placeholder="Outline the project scope..."></textarea>
            </div>

            <div class="form-group">
                <label for="proj_color">Accent Color</label>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <input type="color" id="proj_color" name="color" class="form-input" value="#6366f1" style="width: 50px; height: 40px; padding: 0.2rem; cursor: pointer; border-radius: 8px;">
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">Select a theme accent color for badges and highlights.</span>
                </div>
            </div>

            <div class="form-group">
                <label for="proj_status">Status</label>
                <select id="proj_status" name="status" class="form-input" style="background: #1f2937; cursor: pointer;">
                    <option value="Active">Active</option>
                    <option value="Completed">Completed</option>
                    <option value="Archived">Archived</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="button" class="btn-premium btn-secondary" onclick="closeModal('addProjectModal')">Cancel</button>
                <button type="submit" class="btn-premium">Create Project</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if(modal) modal.classList.add('active');
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if(modal) modal.classList.remove('active');
    }

    // Close modal when clicking outside content
    window.addEventListener('click', function(e) {
        const modals = document.querySelectorAll('.modal-overlay');
        modals.forEach(modal => {
            if(e.target === modal) {
                modal.classList.remove('active');
            }
        });
    });
</script>
@endsection
