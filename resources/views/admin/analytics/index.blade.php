@extends('layouts.app')

@section('page_title', 'Analytics')
@section('breadcrumb', 'Survey performance & insights')

@section('content')

<h1 class="page-title">Analytics</h1>
<p class="page-subtitle">Deep-dive into survey performance and responses</p>

<div class="analytics-top">
    <select class="analytics-select" id="analyticsSelect" onchange="loadSurveyAnalytics()">
        <option value="">Select a survey...</option>
        @foreach($surveys as $survey)
            <option value="{{ $survey->id }}" {{ $selected?->id == $survey->id ? 'selected' : '' }}>
                {{ $survey->title }} ({{ $survey->total_responses }} responses)
            </option>
        @endforeach
    </select>

    @if($selected)
    <div class="export-row">
        <a href="{{ route('admin.export.pdf', $selected) }}" class="btn-export">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
        <a href="{{ route('admin.export.excel', $selected) }}" class="btn-export">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
    </div>
    @endif
</div>

@if($selected)

<div class="analytics-stats">
    <div class="analytics-stat">
        <div class="val mono">{{ $selected->total_responses }}</div>
        <div class="label">Total Responses</div>
    </div>
    <div class="analytics-stat">
        <div class="val mono">{{ $selected->completionRate() }}%</div>
        <div class="label">Completion Rate</div>
    </div>
    <div class="analytics-stat">
        <div class="val mono">{{ $selected->questions->count() }}</div>
        <div class="label">Questions</div>
    </div>
    <div class="analytics-stat">
        <div class="val mono">{{ $avgDaily }}</div>
        <div class="label">Avg Daily</div>
    </div>
</div>

<div class="analytics-charts">
    <div class="chart-card">
        <div class="chart-card-header"><span class="chart-card-title">Daily Responses</span></div>
        <div class="chart-wrap chart-wrap-sm"><canvas id="chartDailyTrend"></canvas></div>
    </div>
    <div class="chart-card">
        <div class="chart-card-header"><span class="chart-card-title">Response Distribution</span></div>
        <div class="chart-wrap chart-wrap-sm"><canvas id="chartDist"></canvas></div>
    </div>
</div>

<div class="chart-card">
    <div class="chart-card-header"><span class="chart-card-title">Question Breakdown</span></div>
    <div class="chart-wrap" style="height:300px"><canvas id="chartBreakdown"></canvas></div>
</div>

@else
<div style="text-align:center;padding:60px 20px;color:var(--text-3)">
    <i class="fas fa-chart-bar" style="font-size:48px;margin-bottom:16px;display:block;opacity:0.3"></i>
    Select a survey above to view its analytics.
</div>
@endif

@endsection
@push('scripts')
<script>
// Always defined — works whether a survey is selected or not
function loadSurveyAnalytics() {
    const id = document.getElementById('analyticsSelect').value;
    if (id) window.location.href = `/admin/analytics/${id}`;
}
</script>

@if($selected)
<script>
const dailyLabels  = @json($dailyLabels);
const dailyData    = @json($dailyData);
const questionData = @json($questionData);

// Daily trend bar chart
new Chart(document.getElementById('chartDailyTrend'), {
    type: 'bar',
    data: {
        labels: dailyLabels,
        datasets: [{ data: dailyData, backgroundColor: 'rgba(99,102,241,0.6)', borderRadius: 4, borderSkipped: false }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
        scales: { x: { grid: { display: false }, ticks: { color: '#5C6080', font: { size: 10 } } },
                  y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#5C6080', font: { size: 10 } } } } }
});

// Distribution doughnut
const firstChoice = questionData.find(q => q.labels && q.labels.length > 0);
if (firstChoice) {
    const colors = ['#6366F1','#22C55E','#F59E0B','#EF4444','#8B5CF6','#22D3EE','#FB7185'];
    new Chart(document.getElementById('chartDist'), {
        type: 'doughnut',
        data: { labels: firstChoice.labels, datasets: [{ data: firstChoice.values, backgroundColor: colors.slice(0, firstChoice.labels.length), borderWidth: 0 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '65%',
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 10, color: '#9498B0', font: { size: 11 } } } } }
    });
}

// Breakdown grouped bar
if (questionData.length > 0) {
    const colors = ['#6366F1','#22C55E','#F59E0B','#EF4444','#8B5CF6'];
    const maxLen = Math.max(...questionData.map(d => d.labels.length));
    const cLabels = questionData[0].labels.slice(0, maxLen);
    const datasets = questionData.map((d, qi) => ({
        label: d.text.length > 30 ? d.text.substring(0, 30) + '...' : d.text,
        data: d.values,
        backgroundColor: colors[qi % colors.length] + 'B3',
        borderRadius: 4,
        borderSkipped: false
    }));
    new Chart(document.getElementById('chartBreakdown'), {
        type: 'bar',
        data: { labels: cLabels, datasets },
        options: { responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'top', labels: { usePointStyle: true, padding: 12, color: '#9498B0', font: { size: 11 } } } },
            scales: { x: { grid: { display: false }, ticks: { color: '#5C6080', font: { size: 10 } } },
                      y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#5C6080', font: { size: 10 } } } } }
    });
}
</script>
@endif
@endpush