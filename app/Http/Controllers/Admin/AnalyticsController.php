<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Services\AnalyticsService;

class AnalyticsController extends Controller
{
    public function __construct(protected AnalyticsService $analyticsService) {}

    /**
     * General analytics overview.
     */
    public function index()
    {
        $surveys  = Survey::where('total_responses', '>', 0)->latest()->get();
        $selected = null;
        $dailyLabels  = [];
        $dailyData    = [];
        $questionData = [];
        $avgDaily     = 0;

        return view('admin.analytics.index', compact(
            'surveys',
            'selected',
            'dailyLabels',
            'dailyData',
            'questionData',
            'avgDaily'
        ));
    }

    /**
     * Analytics for a single survey.
     */
    public function show(Survey $survey)
    {
        $analytics   = $this->analyticsService->surveyAnalytics($survey);
        $dailyStats  = $this->analyticsService->dailyStats($survey);
        $surveys     = Survey::where('total_responses', '>', 0)->latest()->get();
        $selected    = $survey;
        $dailyLabels = $dailyStats['labels'];
        $dailyData   = $dailyStats['data'];
        $avgDaily    = count($dailyData) ? round(array_sum($dailyData) / count($dailyData), 1) : 0;

        $questionData = $analytics['questions']->filter(function ($q) {
            return $q['stats']['type'] === 'choice';
        })->map(function ($q) {
            return [
                'text'   => $q['text'],
                'labels' => $q['stats']['labels'],
                'values' => $q['stats']['data'],
            ];
        })->values()->toArray();

        return view('admin.analytics.index', compact(
            'surveys',
            'selected',
            'dailyLabels',
            'dailyData',
            'questionData',
            'avgDaily'
        ));
    }
    /**
     * Return chart data as JSON (for Chart.js AJAX calls).
     */
    public function chart(Survey $survey)
    {
        $analytics = $this->analyticsService->surveyAnalytics($survey);

        return response()->json([
            'daily_stats' => $analytics['daily_stats'],
            'questions'   => $analytics['questions'],
        ]);
    }
}