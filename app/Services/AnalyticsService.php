<?php

namespace App\Services;

use App\Models\Survey;
use App\Models\Answer;
use App\Models\Responses;
use App\Models\SurveyDailyStat;
use Illuminate\Support\Collection;

class AnalyticsService
{
    /**
     * Summary stats for the admin dashboard.
     */
    public function dashboardStats(): array
    {
        return [
            'total_surveys'       => Survey::count(),
            'active_surveys'      => Survey::where('status', 'active')->count(),
            'total_responses'     => Responses::count(),
            'completed_responses' => Responses::where('is_completed', true)->count(),
        ];
    }

    /**
     * Full analytics for a single survey.
     */
    public function surveyAnalytics(Survey $survey): array
    {
        $survey->load(['questions.options', 'questions.answers']);

        $questionStats = $survey->questions->map(function ($question) {
            return [
                'id'       => $question->id,
                'text'     => $question->question_text,
                'type'     => $question->type,
                'stats'    => $this->questionStats($question),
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

    /**
     * Stats per question based on its type.
     */
    private function questionStats($question): array
    {
        $answers = $question->answers;

        if ($question->isChoiceType()) {
            return $this->choiceStats($question, $answers);
        }

        if ($question->isRatingType()) {
            return $this->ratingStats($answers);
        }

        // Text type: return raw responses
        return [
            'type'      => 'text',
            'responses' => $answers->pluck('answer_text')->filter()->values()->toArray(),
        ];
    }

    /**
     * Count how many times each option was selected.
     */
    private function choiceStats($question, Collection $answers): array
    {
        $options = $question->options->pluck('option_text');
        $counts  = $options->mapWithKeys(fn($opt) => [$opt => 0]);

        foreach ($answers as $answer) {
            // value column holds JSON array for multi_choice
            $selected = $answer->value ?? [$answer->answer_text];

            foreach ((array) $selected as $choice) {
                if ($counts->has($choice)) {
                    $counts[$choice]++;
                }
            }
        }

        return [
            'type'   => 'choice',
            'labels' => $counts->keys()->toArray(),
            'data'   => $counts->values()->toArray(),
        ];
    }

    /**
     * Average, min, max for rating/nps questions.
     */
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

    /**
     * Daily response counts for the last 30 days.
     */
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
