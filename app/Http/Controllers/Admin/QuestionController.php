<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuestionRequest;
use App\Models\Survey;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller
{
    /**
     * List questions for a survey (JSON for the builder).
     */
    public function index(Survey $survey)
    {
        $questions = $survey->questions()
            ->with('options')
            ->ordered()
            ->get();

        return response()->json($questions);
    }

    /**
     * Add a new question to a survey.
     */
    public function store(StoreQuestionRequest $request, Survey $survey)
    {
        $question = DB::transaction(function () use ($request, $survey) {

            $question = Question::create([
                'survey_id'     => $survey->id,
                'question_text' => $request->question_text,
                'type'          => $request->type,
                'is_required'   => $request->boolean('is_required'),
                'order'         => $request->order ?? $survey->questions()->count(),
            ]);

            if ($question->isChoiceType()) {
                foreach ($request->options ?? [] as $index => $opt) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $opt,
                        'order'       => $index,
                    ]);
                }
            }

            return $question;
        });

        return response()->json([
            'success'  => true,
            'question' => $question->load('options'),
        ]);
    }

    /**
     * Update a question and rebuild its options.
     */
    public function update(StoreQuestionRequest $request, Survey $survey, Question $question)
    {
        DB::transaction(function () use ($request, $question) {

            $question->update([
                'question_text' => $request->question_text,
                'type'          => $request->type,
                'is_required'   => $request->boolean('is_required'),
                'order'         => $request->order ?? $question->order,
            ]);

            // Rebuild options
            $question->options()->delete();

            if ($question->isChoiceType()) {
                foreach ($request->options ?? [] as $index => $opt) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $opt,
                        'order'       => $index,
                    ]);
                }
            }
        });

        return response()->json([
            'success'  => true,
            'question' => $question->fresh('options'),
        ]);
    }

    /**
     * Delete a question and its options.
     */
    public function destroy(Survey $survey, Question $question)
    {
        DB::transaction(function () use ($question) {
            $question->options()->delete();
            $question->forceDelete();
        });

        return response()->json(['success' => true]);
    }

    /**
     * Reorder questions via drag and drop.
     * Expects: { "order": [3, 1, 5, 2] } — array of question IDs in new order.
     */
    public function reorder(Request $request, Survey $survey)
    {
        $request->validate([
            'order'   => 'required|array',
            'order.*' => 'integer|exists:questions,id',
        ]);

        foreach ($request->order as $index => $questionId) {
            $question = $survey->questions()->find($questionId);

            if ($question) {
                $question->order = $index;
                $question->save();
            }
        }

        return response()->json(['success' => true]);
    }
}