@extends('layouts.user')

@section('page_title', 'My Responses')

@section('content')

<div class="view active" id="viewMine">
    <header class="list-header">
        <div class="header-row">
            <div>
                <div class="brand">
                    <div class="brand-icon"><i class="fas fa-chart-line"></i></div>
                    <span class="brand-name">SurveyPulse</span>
                </div>
                <p class="header-greeting">Your completed surveys</p>
            </div>
            <a href="{{ route('surveys.index') }}" class="btn-take" style="text-decoration:none">
                <i class="fas fa-arrow-left"></i> Back to Surveys
            </a>
        </div>
    </header>

    <main style="max-width:960px;margin:0 auto;padding:0 24px 60px">

        @forelse($responses as $response)
        <div class="survey-card" style="margin-bottom:16px">
            <div class="card-top">
                <span class="card-category" style="--cat-bg:rgba(52,211,153,0.1);--cat-color:#34D399">
                    <i class="fas fa-check-circle"></i> Completed
                </span>
                <span style="font-size:12px;color:var(--text-3)">
                    {{ $response->submitted_at?->format('M d, Y') ?? $response->created_at->format('M d, Y') }}
                </span>
            </div>
            <h3 class="card-title">{{ $response->survey->title }}</h3>
            <p class="card-desc">{{ $response->survey->description }}</p>
            <div class="card-meta">
                <span class="meta-item">
                    <i class="fas fa-clock"></i>
                    @if($response->time_taken)
                        {{ floor($response->time_taken / 60) }}m {{ $response->time_taken % 60 }}s
                    @else
                        —
                    @endif
                </span>
                <span class="meta-item">
                    <i class="fas fa-list-check"></i> {{ $response->answers->count() }} answers
                </span>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-inbox"></i></div>
            <h3 class="empty-title">No responses yet</h3>
            <p class="empty-desc">You haven't completed any surveys yet.</p>
            <a href="{{ route('surveys.index') }}" class="btn-take" style="display:inline-flex;margin-top:20px;text-decoration:none">
                Browse Surveys <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        @endforelse

        @if($responses->hasPages())
        <div style="margin-top:20px">{{ $responses->links() }}</div>
        @endif

    </main>
</div>

@endsection