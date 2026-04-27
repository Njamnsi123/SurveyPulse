<?php

namespace App\Services;

use App\Models\Survey;
use App\Models\Responses;
use App\Models\Answer;
use App\Models\Activity;
use App\Models\SurveyDailyStat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ResponseService
{
    /**
     * Store a full survey response with all answers.
     */
    public function submit(Survey $survey, array $answers, ?int $timeTaken = null): Responses
    {
        return DB::transaction(function () use ($survey, $answers, $timeTaken) {

            // Create the response record
            $response = Responses::create([
                'survey_id'    => $survey->id,
                'user_id'      => Auth::id(),
                'is_completed' => true,
                'time_taken'   => $timeTaken,
                'submitted_at' => now(),
            ]);

            // Save each answer
            foreach ($answers as $questionId => $value) {
                if ($value === null || $value === '') {
                    continue;
                }

                Answer::create([
                    'response_id' => $response->id,
                    'question_id' => $questionId,
                    'answer_text' => is_array($value) ? null : $value,
                    'value'       => is_array($value) ? $value : null,
                    'rating_value' => is_numeric($value) ? (int) $value : null,
                ]);
            }

            // Update survey performance counters
            $survey->increment('total_responses');
            $survey->increment('completed_responses');

            // Update daily stats
            SurveyDailyStat::updateOrCreate(
                [
                    'survey_id' => $survey->id,
                    'date'      => now()->toDateString(),
                ],
                []
            )->increment('responses_count');

            // Log activity
            Activity::create([
                'user_id'     => Auth::id(),
                'survey_id'   => $survey->id,
                'type'        => 'response_submitted',
                'description' => 'A response was submitted for "' . $survey->title . '".',
            ]);

            return $response;
        });
    }

    /**
     * Check if a user already submitted this survey.
     */
    public function alreadySubmitted(Survey $survey): bool
    {
        if (!Auth::check()) {
            return false;
        }

        return Responses::where('survey_id', $survey->id)
            ->where('user_id', Auth::id())
            ->exists();
    }
}
