<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<title>{{ $survey->title }} Report</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #1a1a2e; background: #fff; padding: 40px; }

    .report-header { border-bottom: 3px solid #6366F1; padding-bottom: 20px; margin-bottom: 30px; }
    .report-brand { font-size: 11px; font-weight: bold; color: #6366F1; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
    .report-title { font-size: 22px; font-weight: bold; color: #1a1a2e; margin-bottom: 4px; }
    .report-desc { font-size: 12px; color: #666; margin-bottom: 12px; }

    .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
    .meta-table td { font-size: 11px; color: #888; padding: 2px 12px 2px 0; width: 25%; }
    .meta-table td span { font-weight: bold; color: #444; }

    .section-title { font-size: 14px; font-weight: bold; color: #1a1a2e; border-left: 4px solid #6366F1; padding-left: 10px; margin-bottom: 16px; margin-top: 28px; }

    .stats-table { width: 100%; border-collapse: separate; border-spacing: 6px; margin-bottom: 20px; }
    .stats-table td { padding: 14px; text-align: center; background: #f8f8ff; border: 1px solid #e5e5f0; }
    .stat-val { font-size: 22px; font-weight: bold; color: #6366F1; display: block; margin-bottom: 4px; }
    .stat-lbl { font-size: 10px; color: #888; text-transform: uppercase; letter-spacing: 0.5px; }

    .question-block { margin-bottom: 24px; page-break-inside: avoid; }
    .question-label { font-size: 12px; font-weight: bold; color: #333; padding: 10px 12px; background: #f5f5ff; border-left: 3px solid #6366F1; margin-bottom: 10px; }
    .question-type-badge { font-size: 9px; font-weight: normal; color: #6366F1; background: #eef; padding: 2px 6px; border-radius: 3px; margin-left: 8px; text-transform: uppercase; }

    .option-table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
    .option-table td { vertical-align: middle; padding: 3px 6px; }
    .opt-label { font-size: 11px; color: #444; width: 32%; }
    .opt-bar-wrap { width: 48%; }
    .opt-bar-bg { background: #eee; border-radius: 3px; height: 9px; width: 100%; }
    .opt-bar-fill { background: #6366F1; border-radius: 3px; height: 9px; }
    .opt-count { font-size: 11px; font-weight: bold; color: #6366F1; width: 10%; text-align: right; }
    .opt-pct { font-size: 10px; color: #aaa; width: 10%; text-align: right; padding-left: 4px; }

    .rating-summary { padding: 12px; background: #f8f8ff; border: 1px solid #e5e5f0; margin-bottom: 8px; }
    .rating-avg { font-size: 28px; font-weight: bold; color: #6366F1; }
    .rating-avg-label { font-size: 11px; color: #888; margin-left: 6px; }
    .rating-dist-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    .rating-dist-table td { vertical-align: middle; padding: 2px 4px; font-size: 11px; }

    .text-response { padding: 6px 10px; background: #fafafa; border-left: 2px solid #ddd; margin-bottom: 6px; font-size: 11px; color: #555; }
    .text-count-badge { font-size: 10px; color: #888; margin-bottom: 8px; }

    .report-footer { margin-top: 40px; padding-top: 14px; border-top: 1px solid #eee; font-size: 10px; color: #aaa; text-align: center; }
</style>
</head>
<body>

{{-- HEADER --}}
<div class="report-header">
    <div class="report-brand">SurveyPulse Analytics Report</div>
    <div class="report-title">{{ $survey->title }}</div>
    @if($survey->description)
    <div class="report-desc">{{ $survey->description }}</div>
    @endif
    <table class="meta-table">
        <tr>
            <td>Status: <span>{{ ucfirst($survey->status) }}</span></td>
            <td>Category: <span>{{ $survey->category->name ?? 'N/A' }}</span></td>
            <td>Created by: <span>{{ $survey->creator->name ?? 'Admin' }}</span></td>
            <td>Generated: <span>{{ now()->format('M d, Y') }}</span></td>
        </tr>
    </table>
</div>

{{-- SUMMARY --}}
<div class="section-title">Summary</div>
<table class="stats-table">
    <tr>
        <td><span class="stat-val">{{ $survey->total_responses }}</span><span class="stat-lbl">Total Responses</span></td>
        <td><span class="stat-val">{{ $survey->completionRate() }}%</span><span class="stat-lbl">Completion Rate</span></td>
        <td><span class="stat-val">{{ $survey->questions->count() }}</span><span class="stat-lbl">Questions</span></td>
        <td><span class="stat-val">{{ $survey->max_responses ?? '∞' }}</span><span class="stat-lbl">Target</span></td>
    </tr>
</table>
@if($survey->start_date || $survey->end_date)
<table class="stats-table">
    <tr>
        <td><span class="stat-val" style="font-size:14px">{{ $survey->start_date?->format('M d, Y') ?? '—' }}</span><span class="stat-lbl">Start Date</span></td>
        <td><span class="stat-val" style="font-size:14px">{{ $survey->end_date?->format('M d, Y') ?? '—' }}</span><span class="stat-lbl">End Date</span></td>
        <td></td><td></td>
    </tr>
</table>
@endif

{{-- QUESTION BREAKDOWN --}}
<div class="section-title">Question Breakdown</div>

@forelse($questionData as $i => $qd)
@php
    $type   = $qd['type'] ?? 'single_choice';
    $total  = array_sum($qd['values'] ?? []);
    $maxVal = max(array_merge($qd['values'] ?? [], [1]));
@endphp

<div class="question-block">
    <div class="question-label">
        Q{{ $i + 1 }}: {{ $qd['text'] }}
        <span class="question-type-badge">{{ str_replace('_', ' ', $type) }}</span>
    </div>

    {{-- CHOICE TYPE --}}
    @if(in_array($type, ['single_choice', 'multi_choice', 'likert']) && !empty($qd['labels']))
        @foreach($qd['labels'] as $j => $label)
        @php
            $count = $qd['values'][$j] ?? 0;
            $pct   = $total > 0 ? round(($count / $total) * 100) : 0;
            $barW  = $maxVal > 0 ? round(($count / $maxVal) * 100) : 0;
        @endphp
        <table class="option-table">
            <tr>
                <td class="opt-label">{{ $label }}</td>
                <td class="opt-bar-wrap">
                    <div class="opt-bar-bg"><div class="opt-bar-fill" style="width:{{ $barW }}%"></div></div>
                </td>
                <td class="opt-count">{{ $count }}</td>
                <td class="opt-pct">{{ $pct }}%</td>
            </tr>
        </table>
        @endforeach
        <p style="font-size:10px;color:#aaa;margin-top:6px">Total responses: {{ $total }}</p>

    {{-- RATING / NPS --}}
    @elseif(in_array($type, ['rating', 'nps']) && isset($qd['average']))
        <div class="rating-summary">
            <span class="rating-avg">{{ $qd['average'] }}</span>
            <span class="rating-avg-label">/ {{ $type === 'nps' ? '10' : '5' }} average score &nbsp;·&nbsp; {{ array_sum($qd['values']) }} responses</span>
            <table class="rating-dist-table">
                @foreach($qd['labels'] as $j => $label)
                @php
                    $count = $qd['values'][$j] ?? 0;
                    $barW  = $maxVal > 0 ? round(($count / $maxVal) * 100) : 0;
                @endphp
                <tr>
                    <td style="width:8%;color:#666">{{ $label }}</td>
                    <td style="width:72%">
                        <div class="opt-bar-bg"><div class="opt-bar-fill" style="width:{{ $barW }}%"></div></div>
                    </td>
                    <td style="width:20%;text-align:right;color:#6366F1;font-weight:bold">{{ $count }}</td>
                </tr>
                @endforeach
            </table>
        </div>

    {{-- TEXT RESPONSES --}}
    @elseif(in_array($type, ['text_short', 'text_long']) && !empty($qd['responses']))
        <p class="text-count-badge">{{ count($qd['responses']) }} response(s)</p>
        @foreach(array_slice($qd['responses'], 0, 10) as $resp)
        <div class="text-response">{{ $resp }}</div>
        @endforeach
        @if(count($qd['responses']) > 10)
        <p style="font-size:10px;color:#aaa">... and {{ count($qd['responses']) - 10 }} more responses</p>
        @endif

    @else
        <p style="font-size:11px;color:#aaa;padding:8px 0">No responses recorded yet.</p>
    @endif

</div>
@empty
<p style="color:#888;font-size:12px;padding:16px 0">No question data available yet.</p>
@endforelse

{{-- FOOTER --}}
<div class="report-footer">
    SurveyPulse Generated on {{ now()->format('F d, Y \a\t H:i') }} ... Confidential
</div>

</body>
</html>