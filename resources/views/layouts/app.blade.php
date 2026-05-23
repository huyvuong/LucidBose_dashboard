<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LucidBose Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <div class="app-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <a href="{{ route('dashboard') }}" class="logo">
                <div class="logo-icon">L</div>
                <span class="logo-text">LucidBose</span>
            </a>

            <nav class="nav-container">
                <ul class="nav-links">
                    <li class="nav-item {{ Route::is('dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}">
                            <!-- SVG Dashboard Icon -->
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item {{ Route::is('projects.*') ? 'active' : '' }}">
                        <a href="{{ route('projects.index') }}">
                            <!-- SVG Folder Icon -->
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
                            <span>Projects</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="sidebar-footer">
                <div class="user-avatar">DU</div>
                <div class="user-info">
                    <span class="user-name">Demo User</span>
                    <span class="user-role">Product Architect</span>
                </div>
            </div>
        </aside>

        <!-- Main Viewport Content -->
        <main class="main-viewport">
            <!-- Alert Display -->
            @if(session('success'))
                <div class="toast-container">
                    <div class="toast">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
                <script>
                    setTimeout(() => {
                        const toast = document.querySelector('.toast-container');
                        if(toast) toast.style.opacity = '0';
                    }, 3500);
                </script>
            @endif

            @yield('content')
        </main>
    </div>

    @yield('scripts')
</body>
</html>
