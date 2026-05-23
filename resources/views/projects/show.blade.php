@extends('layouts.app')

@section('title')
    LucidBose Dashboard - {{ $project->name }}
@endsection

@section('content')
<!-- Project Header Navigation -->
<div style="margin-bottom: 2rem;">
    <a href="{{ route('projects.index') }}" style="color: var(--text-secondary); text-decoration: none; font-size: 0.88rem; display: flex; align-items: center; gap: 0.4rem;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        Back to Projects
    </a>
</div>

<div class="header-wrapper" style="margin-bottom: 1.5rem;">
    <div>
        <div style="display: flex; align-items: center; gap: 0.85rem;">
            <h1 class="page-title">{{ $project->name }}</h1>
            <div class="project-color-badge" style="--project-color: {{ $project->color }}; background-color: {{ $project->color }}; width: 18px; height: 18px;"></div>
        </div>
        <p class="page-subtitle" style="margin-top: 0.5rem; max-width: 800px;">{{ $project->description ?: 'No project description provided.' }}</p>
    </div>
    <div style="display: flex; gap: 0.75rem;">
        <button class="btn-premium btn-secondary" onclick="openModal('editProjectModal')">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path></svg>
            <span>Edit Project</span>
        </button>
        <button class="btn-premium" onclick="openModal('addTaskModal')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Add Task</span>
        </button>
    </div>
</div>

<!-- Project Completion Progress Indicator -->
<div class="card-premium" style="padding: 1.25rem 1.75rem; margin-bottom: 2.5rem; display: flex; align-items: center; gap: 2rem;">
    <div style="flex: 1;">
        <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.4rem; color: var(--text-secondary); font-weight: 500;">
            <span>Project Completion Rate</span>
            <span style="font-weight: 700; color: white;">{{ $project->completion_percentage }}%</span>
        </div>
        <div class="progress-container" style="height: 8px;">
            <div class="progress-bar" style="width: {{ $project->completion_percentage }}%; background: linear-gradient(90deg, {{ $project->color }}, #ffffff);"></div>
        </div>
    </div>
    <div style="border-left: 1px solid var(--border-color); padding-left: 2rem; display: flex; gap: 1.5rem;">
        <div style="text-align: center;">
            <span style="font-size: 0.75rem; color: var(--text-secondary); font-weight: 500;">TOTAL</span>
            <div style="font-family: var(--font-heading); font-weight: 700; font-size: 1.4rem; color: white; margin-top: 0.15rem;">{{ $project->tasks()->count() }}</div>
        </div>
        <div style="text-align: center;">
            <span style="font-size: 0.75rem; color: var(--todo); font-weight: 500;">ACTIVE</span>
            <div style="font-family: var(--font-heading); font-weight: 700; font-size: 1.4rem; color: white; margin-top: 0.15rem;">{{ $project->tasks()->where('status', '!=', 'Completed')->count() }}</div>
        </div>
        <div style="text-align: center;">
            <span style="font-size: 0.75rem; color: var(--completed); font-weight: 500;">DONE</span>
            <div style="font-family: var(--font-heading); font-weight: 700; font-size: 1.4rem; color: white; margin-top: 0.15rem;">{{ $project->tasks()->where('status', 'Completed')->count() }}</div>
        </div>
    </div>
</div>

<!-- Visual Kanban Board -->
<div class="kanban-board">
    @foreach(['To Do' => 'todo', 'In Progress' => 'progress', 'Review' => 'review', 'Completed' => 'completed'] as $statusName => $statusKey)
        <div class="kanban-column" data-status="{{ $statusName }}" ondragover="allowDrop(event)" ondrop="drop(event, '{{ $statusName }}')">
            <div class="column-header">
                <div class="column-title">
                    <span class="column-indicator indicator-{{ $statusKey }}"></span>
                    {{ $statusName }}
                </div>
                <span class="column-count">{{ $kanban[$statusName]->count() }}</span>
            </div>
            
            <div class="tasks-container">
                @foreach($kanban[$statusName] as $task)
                    <div class="task-card" id="task-{{ $task->id }}" draggable="true" ondragstart="drag(event, {{ $task->id }})">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem; gap: 0.5rem;">
                            <h4 class="task-title" style="margin-bottom: 0; word-break: break-word;">{{ $task->title }}</h4>
                            <span class="badge-priority priority-{{ strtolower($task->priority) }}">{{ $task->priority }}</span>
                        </div>
                        <p class="task-description">{{ $task->description }}</p>
                        
                        <div class="task-meta">
                            <div class="task-date">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                <span>{{ $task->due_date ? $task->due_date->format('M d, Y') : 'No due date' }}</span>
                            </div>
                            
                            <div class="task-actions">
                                <!-- Status swap controls (inline triggers) -->
                                @if($statusName !== 'To Do')
                                    <!-- Move Left -->
                                    <form action="{{ route('tasks.update', $task->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="{{ $statusName === 'Completed' ? 'Review' : ($statusName === 'Review' ? 'In Progress' : 'To Do') }}">
                                        <button type="submit" class="btn-inline" title="Move Left">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                                        </button>
                                    </form>
                                @endif
                                
                                @if($statusName !== 'Completed')
                                    <!-- Move Right -->
                                    <form action="{{ route('tasks.update', $task->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="{{ $statusName === 'To Do' ? 'In Progress' : ($statusName === 'In Progress' ? 'Review' : 'Completed') }}">
                                        <button type="submit" class="btn-inline" title="Move Right">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                        </button>
                                    </form>
                                @endif

                                <!-- Delete Task -->
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?');" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-inline btn-delete" title="Delete Task">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                @if($kanban[$statusName]->count() === 0)
                    <div style="border: 2px dashed rgba(255, 255, 255, 0.03); border-radius: 14px; padding: 2rem 1rem; text-align: center; color: var(--text-muted); font-size: 0.8rem;">
                        Empty column
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</div>

<!-- Add Task Modal -->
<div id="addTaskModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Create New Task</h3>
            <button class="modal-close" onclick="closeModal('addTaskModal')">&times;</button>
        </div>
        
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <input type="hidden" name="project_id" value="{{ $project->id }}">
            
            <div class="form-group">
                <label for="task_title">Task Title <span style="color: #f87171;">*</span></label>
                <input type="text" id="task_title" name="title" class="form-input" placeholder="e.g., Integrate Auth APIs" required>
            </div>

            <div class="form-group">
                <label for="task_description">Description</label>
                <textarea id="task_description" name="description" class="form-input" style="min-height: 80px; resize: vertical;" placeholder="Outline the task details..."></textarea>
            </div>

            <div class="form-group">
                <label for="task_status">Initial Column</label>
                <select id="task_status" name="status" class="form-input" style="background: #1f2937; cursor: pointer;">
                    <option value="To Do">To Do</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Review">Review</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>

            <div class="form-group">
                <label for="task_priority">Priority</label>
                <select id="task_priority" name="priority" class="form-input" style="background: #1f2937; cursor: pointer;">
                    <option value="Low">Low</option>
                    <option value="Medium" selected>Medium</option>
                    <option value="High">High</option>
                </select>
            </div>

            <div class="form-group">
                <label for="task_due_date">Due Date</label>
                <input type="date" id="task_due_date" name="due_date" class="form-input" style="cursor: pointer;">
            </div>

            <div class="form-actions">
                <button type="button" class="btn-premium btn-secondary" onclick="closeModal('addTaskModal')">Cancel</button>
                <button type="submit" class="btn-premium">Create Task</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Project Modal -->
<div id="editProjectModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Edit Project Details</h3>
            <button class="modal-close" onclick="closeModal('editProjectModal')">&times;</button>
        </div>
        
        <form action="{{ route('projects.update', $project->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="edit_proj_name">Project Name <span style="color: #f87171;">*</span></label>
                <input type="text" id="edit_proj_name" name="name" class="form-input" value="{{ $project->name }}" required>
            </div>

            <div class="form-group">
                <label for="edit_proj_description">Description</label>
                <textarea id="edit_proj_description" name="description" class="form-input" style="min-height: 80px; resize: vertical;">{{ $project->description }}</textarea>
            </div>

            <div class="form-group">
                <label for="edit_proj_color">Accent Color</label>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <input type="color" id="edit_proj_color" name="color" class="form-input" value="{{ $project->color }}" style="width: 50px; height: 40px; padding: 0.2rem; cursor: pointer; border-radius: 8px;">
                    <span style="font-size: 0.85rem; color: var(--text-secondary);">Customize project branding color accent.</span>
                </div>
            </div>

            <div class="form-group">
                <label for="edit_proj_status">Status</label>
                <select id="edit_proj_status" name="status" class="form-input" style="background: #1f2937; cursor: pointer;">
                    <option value="Active" {{ $project->status === 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Completed" {{ $project->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                    <option value="Archived" {{ $project->status === 'Archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="button" class="btn-premium btn-secondary" onclick="closeModal('editProjectModal')">Cancel</button>
                <button type="submit" class="btn-premium">Save Changes</button>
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

    // Native HTML5 Drag and Drop Functionality
    function drag(ev, taskId) {
        ev.dataTransfer.setData("taskId", taskId);
        ev.target.style.opacity = "0.5";
    }

    // Reset card opacity when drag ends
    document.addEventListener("dragend", function(ev) {
        if(ev.target.classList.contains("task-card")) {
            ev.target.style.opacity = "1";
        }
    });

    function allowDrop(ev) {
        ev.preventDefault();
    }

    function drop(ev, columnStatus) {
        ev.preventDefault();
        const taskId = ev.dataTransfer.getData("taskId");
        if (!taskId) return;

        // Find drop column (climb up DOM if dropped directly on another card)
        let dropTarget = ev.target;
        while (dropTarget && !dropTarget.classList.contains("kanban-column")) {
            dropTarget = dropTarget.parentElement;
        }
        
        if (!dropTarget) return;

        // Perform AJAX update to update status
        const updateUrl = "{{ url('tasks') }}/" + taskId;
        
        fetch(updateUrl, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                status: columnStatus
            })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                // Instantly reload to update complete-percentages, statistics, and counts!
                window.location.reload();
            } else {
                console.error("Task update failed:", data.message);
            }
        })
        .catch(error => {
            console.error("Network error during task drop transition:", error);
        });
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
