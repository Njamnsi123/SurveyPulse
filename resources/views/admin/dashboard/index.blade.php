@extends('layouts.app')

@section('page_title', 'Dashboard')
@section('breadcrumb', 'Overview & Analytics')

@section('content')

<h1 class="page-title">Dashboard</h1>
<p class="page-subtitle">Your survey performance at a glance</p>

{{-- STAT CARDS --}}
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-card-icon indigo">
            <i class="fas fa-clipboard-list"></i>
        </div>
        <div class="stat-card-value mono">{{ $totalSurveys }}</div>
        <div class="stat-card-label">Total Surveys</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon green">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-card-value mono">{{ number_format($totalResponses) }}</div>
        <div class="stat-card-label">Total Responses</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon amber">
            <i class="fas fa-bolt"></i>
        </div>
        <div class="stat-card-value mono">{{ $activeSurveys }}</div>
        <div class="stat-card-label">Active Surveys</div>
    </div>

    <div class="stat-card">
        <div class="stat-card-icon rose">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-card-value mono">{{ number_format($completedResponses) }}</div>
        <div class="stat-card-label">Completed Responses</div>
    </div>

</div>

{{-- CHARTS ROW --}}
<div class="charts-row">

    <div class="chart-card">
        <div class="chart-card-header">
            <span class="chart-card-title">Response Trends</span>
        </div>
        <div class="chart-wrap">
            <canvas id="chartTrend"></canvas>
        </div>
    </div>

    <div class="chart-card">
        <div class="chart-card-header">
            <span class="chart-card-title">Survey Status</span>
        </div>
        <div class="chart-wrap">
            <canvas id="chartStatus"></canvas>
        </div>
    </div>

</div>

{{-- ACTIVITY + QUICK ACTIONS --}}
<div class="activity-section">

    <div class="activity-card">
        <div class="activity-title">Recent Activity</div>

        @forelse($recentActivities as $activity)
        <div class="activity-item">
            <div class="activity-dot
                @if($activity->type === 'survey_created') blue
                @elseif($activity->type === 'response_submitted') green
                @elseif($activity->type === 'survey_updated') amber
                @elseif($activity->type === 'survey_closed') purple
                @endif
            "></div>
            <div>
                <div class="activity-text">
                    @if($activity->user)
                        <strong>{{ $activity->user->name }}</strong>
                    @endif
                    {{ $activity->description }}
                    @if($activity->survey)
                        ....<strong>{{ $activity->survey->title }}</strong>
                    @endif
                </div>
                <div class="activity-time">{{ $activity->created_at->diffForHumans() }}</div>
            </div>
        </div>
        @empty
        <p style="font-size:13px;color:var(--text-3);padding:12px 0">No recent activity yet.</p>
        @endforelse
    </div>

    <div class="activity-card">
        <div class="activity-title">Quick Actions</div>
        <div class="quick-actions">
            <a href="{{ route('admin.surveys.create') }}" class="quick-btn">
                <i style="background:linear-gradient(135deg,var(--primary),var(--primary-light));width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px;">
                    <span class="fas fa-plus"></span>
                </i>
                Create New Survey
            </a>
            <a href="{{ route('admin.analytics.index') }}" class="quick-btn">
                <i style="background:linear-gradient(135deg,var(--purple),#A78BFA);width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px;">
                    <span class="fas fa-chart-pie"></span>
                </i>
                View Analytics
            </a>
            <a href="{{ route('admin.surveys.index') }}" class="quick-btn">
                <i style="background:linear-gradient(135deg,var(--success),#4ADE80);width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px;">
                    <span class="fas fa-list"></span>
                </i>
                Manage Surveys
            </a>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
// Status chart data from PHP
const statusData = {
    active: {{ $statusCounts['active'] ?? 0 }},
    draft: {{ $statusCounts['draft'] ?? 0 }},
    closed: {{ $statusCounts['closed'] ?? 0 }},
    scheduled: {{ $statusCounts['scheduled'] ?? 0 }},
};

// Trend chart — last 7 days labels
const trendLabels = @json($trendLabels);
const trendData   = @json($trendData);

// Trend chart
new Chart(document.getElementById('chartTrend'), {
    type: 'line',
    data: {
        labels: trendLabels,
        datasets: [{
            data: trendData,
            borderColor: '#6366F1',
            backgroundColor: 'rgba(99,102,241,0.08)',
            fill: true,
            tension: 0.4,
            pointRadius: 3,
            pointBackgroundColor: '#6366F1',
            borderWidth: 2.5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { color: '#5C6080' } },
            y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#5C6080' } }
        }
    }
});

// Status doughnut
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: ['Active', 'Draft', 'Closed', 'Scheduled'],
        datasets: [{
            data: [statusData.active, statusData.draft, statusData.closed, statusData.scheduled],
            backgroundColor: ['#22C55E', '#6366F1', '#64748B', '#F59E0B'],
            borderWidth: 0,
            hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { usePointStyle: true, pointStyle: 'circle', padding: 14, color: '#9498B0' }
            }
        }
    }
});
</script>
@endpush