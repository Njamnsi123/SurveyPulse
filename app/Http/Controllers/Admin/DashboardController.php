<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\Responses;
use App\Models\Activity;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Core stats
        $totalSurveys       = Survey::count();
        $totalResponses     = Responses::count();
        $activeSurveys      = Survey::where('status', 'active')->count();
        $completedResponses = Responses::where('is_completed', true)->count();

        // Status breakdown for doughnut chart
        $statusCounts = Survey::selectRaw("status, COUNT(*) as count")
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Last 7 days trend
        $trendLabels = [];
        $trendData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $trendLabels[] = $date->format('D'); // Mon, Tue...
            $trendData[]   = Responses::whereDate('submitted_at', $date)->count();
        }

        // Recent activity
        $recentActivities = Activity::with(['user', 'survey'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalSurveys',
            'totalResponses',
            'activeSurveys',
            'completedResponses',
            'statusCounts',
            'trendLabels',
            'trendData',
            'recentActivities'
        ));
    }
}
