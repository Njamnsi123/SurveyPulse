@extends('layouts.app')

@section('page_title', 'Survey Details')
@section('breadcrumb', 'Surveys / ' . $survey->title)

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px">
    <div>
        <h1 class="page-title" style="margin-bottom:4px">{{ $survey->title }}</h1>
        <p class="page-subtitle" style="margin-bottom:0">{{ $survey->description }}</p>
    </div>
    <div style="display:flex;gap:8px">
        <a href="{{ route('admin.surveys.edit', $survey) }}" class="btn-outline">
            <i class="fas fa-pen"></i> Edit
        </a>
        <a href="{{ route('admin.analytics.index', $survey) }}" class="btn-primary">
            <i class="fas fa-chart-pie"></i> Analytics
        </a>
    </div>
</div>

{{-- Meta info --}}
<div class="stats-grid" style="margin-bottom:24px">
    <div class="stat-card">
        <div class="stat-card-icon indigo"><i class="fas fa-clipboard-list"></i></div>
        <div class="stat-card-value mono">{{ $survey->questions->count() }}</div>
        <div class="stat-card-label">Questions</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon green"><i class="fas fa-users"></i></div>
        <div class="stat-card-value mono">{{ $survey->total_responses }}</div>
        <div class="stat-card-label">Responses</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon amber"><i class="fas fa-check-circle"></i></div>
        <div class="stat-card-value mono">{{ $survey->completionRate() }}%</div>
        <div class="stat-card-label">Completion Rate</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon rose">
            <i class="fas fa-circle" style="font-size:10px"></i>
        </div>
        <div class="stat-card-value mono" style="font-size:16px">{{ ucfirst($survey->status) }}</div>
        <div class="stat-card-label">Status</div>
    </div>
</div>

{{-- Questions list --}}
<div class="builder-card" style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius);padding:24px">
    <h3 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:20px">Questions</h3>
    @foreach($survey->questions as $i => $question)
    <div style="padding:16px 0;border-bottom:1px solid var(--border);{{ $loop->last ? 'border-bottom:none' : '' }}">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
            <span class="q-num">Q{{ $i + 1 }}</span>
            <span style="font-size:11px;font-weight:600;color:var(--text-3);background:var(--bg-input);padding:3px 8px;border-radius:4px">
                {{ str_replace('_', ' ', $question->type) }}
            </span>
            @if($question->is_required)
            <span style="font-size:11px;font-weight:600;color:var(--danger)">Required</span>
            @endif
        </div>
        <p style="font-size:14px;font-weight:600;margin-bottom:8px">{{ $question->question_text }}</p>
        @if($question->options->count())
        <ul style="list-style:none;display:flex;flex-wrap:wrap;gap:6px">
            @foreach($question->options as $opt)
            <li style="font-size:12px;padding:4px 10px;background:var(--bg-input);border-radius:4px;color:var(--text-2)">
                {{ $opt->option_text }}
            </li>
            @endforeach
        </ul>
        @endif
    </div>
    @endforeach
</div>

@endsection 
