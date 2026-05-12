<?php

namespace App\Services;

use App\Models\Survey;
use App\Models\SurveyDailyStat;
use Illuminate\Support\Collection;

class AnalyticsService
{
    public function dashboardStats(): array
    {
        return [
            'total_surveys'       => Survey::count(),
            'active_surveys'      => Survey::where('status', 'active')->count(),
            'total_responses'     => \App\Models\Responses::count(),
            'completed_responses' => \App\Models\Responses::where('is_completed', true)->count(),
        ];
    }

    public function surveyAnalytics(Survey $survey): array
    {
        $survey->load(['questions.options', 'questions.answers']);

        $questionStats = $survey->questions->map(function ($question) {
            return [
                'id'    => $question->id,
                'text'  => $question->question_text,
                'type'  => $question->type,
                'stats' => $this->questionStats($question),
            ];
        });

        return [
            'survey'          => $survey,
            'total_responses' => $survey->total_responses,
            'completion_rate' => $survey->completionRate(),
            'questions'       => $questionStats,
            'daily_stats'     => $this->dailyStats($survey),
        ];
    }

    private function questionStats($question): array
    {
        $answers = $question->answers;

        if ($question->isChoiceType()) {
            return $this->choiceStats($question, $answers);
        }

        if ($question->isRatingType()) {
            return $this->ratingStats($answers);
        }

        return [
            'type'      => 'text',
            'responses' => $answers->pluck('answer_text')->filter()->values()->toArray(),
        ];
    }

    private function choiceStats($question, Collection $answers): array
    {
        $options = $question->options->pluck('option_text');

        // Use a plain PHP array — Collection does not support indirect increment
        $counts = [];
        foreach ($options as $opt) {
            $counts[$opt] = 0;
        }

        foreach ($answers as $answer) {
            // value holds JSON array for multi_choice
            $selected = $answer->value ?? [$answer->answer_text];

            foreach ((array) $selected as $choice) {
                if (array_key_exists($choice, $counts)) {
                    $counts[$choice]++;
                }
            }
        }

        return [
            'type'   => 'choice',
            'labels' => array_keys($counts),
            'data'   => array_values($counts),
        ];
    }

    private function ratingStats(Collection $answers): array
    {
        $values = $answers->pluck('rating_value')->filter();

        if ($values->isEmpty()) {
            return ['type' => 'rating', 'average' => 0, 'min' => 0, 'max' => 0, 'count' => 0];
        }

        return [
            'type'    => 'rating',
            'average' => round($values->avg(), 2),
            'min'     => $values->min(),
            'max'     => $values->max(),
            'count'   => $values->count(),
        ];
    }

    public function dailyStats(Survey $survey): array
    {
        $stats = SurveyDailyStat::where('survey_id', $survey->id)
            ->orderBy('date')
            ->get();

        return [
            'labels' => $stats->pluck('date')->map(fn($d) => $d->format('M d'))->toArray(),
            'data'   => $stats->pluck('responses_count')->toArray(),
        ];
    }
}