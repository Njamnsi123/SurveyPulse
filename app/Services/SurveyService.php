<?php

namespace App\Services;

use App\Models\Survey;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SurveyService
{
    /**
     * Create a survey with its questions and options.
     */
    public function create(array $data): Survey
    {
        return DB::transaction(function () use ($data) {

            $survey = Survey::create([
                'title'         => $data['title'],
                'description'   => $data['description'] ?? null,
                'category_id'   => $data['category_id'] ?? null,
                'created_by'    => Auth::id(),
                'status'        => $data['status'] ?? 'draft',
                'start_date'    => $data['start_date'] ?? null,
                'end_date'      => $data['end_date'] ?? null,
                'max_responses' => $data['max_responses'] ?? null,
                'is_anonymous'  => $data['is_anonymous'] ?? false,
            ]);

            $this->syncQuestions($survey, $data['structure']);

            Activity::create([
                'user_id'     => Auth::id(),
                'survey_id'   => $survey->id,
                'type'        => 'survey_created',
                'description' => 'Survey "' . $survey->title . '" was created.',
            ]);

            return $survey;
        });
    }

    /**
     * Update a survey and rebuild its questions.
     */
    public function update(Survey $survey, array $data): Survey
    {
        return DB::transaction(function () use ($survey, $data) {

            $survey->update([
                'title'         => $data['title'] ?? $survey->title,
                'description'   => $data['description'] ?? $survey->description,
                'category_id'   => $data['category_id'] ?? $survey->category_id,
                'status'        => $data['status'] ?? $survey->status,
                'start_date'    => $data['start_date'] ?? $survey->start_date,
                'end_date'      => $data['end_date'] ?? $survey->end_date,
                'max_responses' => $data['max_responses'] ?? $survey->max_responses,
                'is_anonymous'  => $data['is_anonymous'] ?? $survey->is_anonymous,
            ]);

            if (isset($data['structure'])) {
                // Delete old questions and rebuild
                $survey->questions()->each(function ($q) {
                    $q->options()->delete();
                    $q->delete();
                });

                $this->syncQuestions($survey, $data['structure']);
            }

            Activity::create([
                'user_id'     => Auth::id(),
                'survey_id'   => $survey->id,
                'type'        => 'survey_updated',
                'description' => 'Survey "' . $survey->title . '" was updated.',
            ]);

            return $survey->fresh();
        });
    }

    /**
     * Soft delete a survey.
     */
    public function delete(Survey $survey): void
    {
        DB::transaction(function () use ($survey) {
            Activity::create([
                'user_id'     => Auth::id(),
                'survey_id'   => $survey->id,
                'type'        => 'survey_closed',
                'description' => 'Survey "' . $survey->title . '" was deleted.',
            ]);

            $survey->delete();
        });
    }

    /**
     * Save questions and their options for a survey.
     */
    private function syncQuestions(Survey $survey, array $structure): void
    {
        foreach ($structure as $index => $q) {

            $question = Question::create([
                'survey_id'     => $survey->id,
                'question_text' => $q['text'],
                'type'          => str_replace('-', '_', $q['type']),
                'is_required'   => $q['required'] ?? false,
                'order'         => $index,
            ]);

            if (in_array($q['type'], ['single_choice', 'single-choice', 'multi_choice', 'multi-choice', 'likert'])) {
                foreach ($q['options'] ?? [] as $optIndex => $opt) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $opt,
                        'order'       => $optIndex,
                    ]);
                }
            }
        }
    }
}
