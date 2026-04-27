@extends('layouts.app')

@section('page_title', 'Surveys')
@section('breadcrumb', 'Manage all surveys')

@section('content')

<h1 class="page-title">Surveys</h1>
<p class="page-subtitle">Manage all your surveys in one place</p>

<div class="table-header">
    <div class="table-search">
        <i class="fas fa-search"></i>
        <input type="text" id="surveySearch" placeholder="Search surveys..." oninput="filterTable()">
    </div>
    <div class="table-actions">
        <a href="{{ route('admin.surveys.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> New Survey
        </a>
    </div>
</div>

<div class="data-table">
    <table>
        <thead>
            <tr>
                <th>Survey</th>
                <th>Status</th>
                <th>Responses</th>
                <th>Completion</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="surveyTableBody">
            @forelse($surveys as $survey)
            <tr class="survey-row" data-title="{{ strtolower($survey->title) }}">

                <td>
                    <div class="survey-name-cell">
                        <strong>{{ $survey->title }}</strong>
                        <small>{{ $survey->category->name ?? 'Uncategorized' }} · {{ $survey->questions_count }} questions</small>
                    </div>
                </td>

                <td>
                    <span class="status-badge badge-{{ $survey->status }}">
                        <span class="dot"></span>
                        {{ ucfirst($survey->status) }}
                    </span>
                </td>

                <td>
                    <span class="mono" style="font-weight:600">{{ $survey->total_responses }}</span>
                    @if($survey->max_responses)
                        <span style="color:var(--text-3);font-size:12px"> / {{ $survey->max_responses }}</span>
                    @endif
                </td>

                <td>
                    @php
                        $pct = $survey->max_responses > 0
                            ? min(100, round($survey->total_responses / $survey->max_responses * 100))
                            : 0;
                    @endphp
                    <div style="display:flex;align-items:center;gap:10px">
                        <div class="progress-bar-mini">
                            <div class="fill" style="width:{{ $pct }}%"></div>
                        </div>
                        <span class="mono" style="font-size:13px;font-weight:600;color:var(--text-2)">{{ $survey->completionRate() }}%</span>
                    </div>
                </td>

                <td style="font-size:13px;color:var(--text-3)">
                    {{ $survey->created_at->format('Y-m-d') }}
                </td>

                <td>
                    <div class="table-cell-actions">
                        <a href="{{ route('admin.analytics.index', $survey) }}" class="tbl-btn" title="Analytics">
                            <i class="fas fa-chart-pie"></i>
                        </a>
                        <a href="{{ route('admin.surveys.edit', $survey) }}" class="tbl-btn" title="Edit">
                            <i class="fas fa-pen"></i>
                        </a>
                        <a href="{{ route('admin.surveys.show', $survey) }}" class="tbl-btn" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <button class="tbl-btn danger" title="Delete"
                            onclick="deleteSurvey({{ $survey->id }}, '{{ addslashes($survey->title) }}')">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;padding:40px;color:var(--text-3)">
                    No surveys yet. <a href="{{ route('admin.surveys.create') }}" style="color:var(--primary)">Create your first one.</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
@if($surveys->hasPages())
<div style="margin-top:20px;display:flex;justify-content:flex-end">
    {{ $surveys->links() }}
</div>
@endif

@endsection

@push('scripts')
<script>
function filterTable() {
    const q = document.getElementById('surveySearch').value.toLowerCase();
    document.querySelectorAll('.survey-row').forEach(row => {
        row.style.display = row.dataset.title.includes(q) ? '' : 'none';
    });
}
</script>
@endpush