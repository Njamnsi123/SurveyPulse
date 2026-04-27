<aside class="sidebar" id="sidebar">

    <button class="sb-toggle" onclick="toggleSidebar()">
        <i class="fas fa-chevron-left"></i>
    </button>

    <div class="sb-logo">
        <div class="sb-logo-icon">
            <i class="fas fa-chart-line"></i>
        </div>
        <span class="sb-logo-text">SurveyPulse</span>
    </div>

    <div class="sb-section">Main</div>

    <nav class="sb-nav">

        <a href="{{ route('admin.dashboard') }}" class="sb-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" data-tip="Dashboard">
            <i class="fas fa-th-large"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.surveys.index') }}" class="sb-item {{ request()->routeIs('admin.surveys.*') ? 'active' : '' }}" data-tip="Surveys">
            <i class="fas fa-clipboard-list"></i>
            <span>Surveys</span>
        </a>

        <a href="{{ route('admin.surveys.create') }}" class="sb-item {{ request()->routeIs('admin.surveys.create') ? 'active' : '' }}" data-tip="Create Survey">
            <i class="fas fa-plus-circle"></i>
            <span>Create Survey</span>
        </a>

        <a href="{{ route('admin.analytics.index') }}" class="sb-item {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}" data-tip="Analytics">
            <i class="fas fa-chart-bar"></i>
            <span>Analytics</span>
        </a>

        <div class="sb-section">Management</div>

        <a href="#" class="sb-item" data-tip="Users">
            <i class="fas fa-users"></i>
            <span>Users</span>
        </a>

        <a href="#" class="sb-item" data-tip="Settings">
            <i class="fas fa-cog"></i>
            <span>Settings</span>
        </a>

    </nav>

    <div class="sb-bottom">
        <div class="sb-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="sb-user-info">
            <div class="sb-user-name">{{ auth()->user()->name }}</div>
            <div class="sb-user-role">{{ ucfirst(auth()->user()->role ?? 'user') }}</div>
        </div>
    </div>

</aside>