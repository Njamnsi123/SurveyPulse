<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\Answer;

class ExportController extends Controller
{
    public function pdf(Survey $survey)
    {
        $survey->load(['questions.options', 'responses', 'category', 'creator']);

        // Build question data for the report
        $questionData = $this->buildQuestionData($survey);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.exports.survey-pdf', compact('survey', 'questionData'));

        return $pdf->download($this->filename($survey->title) . '.pdf');
    }

    public function excel(Survey $survey)
    {
        $survey->load(['questions.options', 'responses', 'category']);
        $questionData = $this->buildQuestionData($survey);

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\SurveyExport($survey, $questionData),
            $this->filename($survey->title) . '.xlsx'
        );
    }

    private function buildQuestionData(Survey $survey): array
    {
        $data = [];
        foreach ($survey->questions as $question) {
            if (!in_array($question->type, ['single_choice', 'multi_choice', 'likert'])) continue;
            $labels = [];
            $values = [];
            foreach ($question->options as $option) {
                $count = Answer::where('question_id', $question->id)
                    ->where('value', 'like', '%' . $option->option_text . '%')
                    ->count();
                $labels[] = $option->option_text;
                $values[] = $count;
            }
            if (!empty($labels)) {
                $data[] = ['text' => $question->question_text, 'labels' => $labels, 'values' => $values];
            }
        }
        return $data;
    }

    private function filename(string $title): string
    {
        return preg_replace('/[^a-zA-Z0-9_]/', '_', $title) . '_Report';
    }
}