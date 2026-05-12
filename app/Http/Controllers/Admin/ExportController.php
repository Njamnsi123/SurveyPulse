<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\Answer;
use App\Exports\SurveyExport;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function pdf(Survey $survey)
    {
        $survey->load(['questions.options', 'questions.answers', 'responses', 'category', 'creator']);

        $questionData = $this->buildQuestionData($survey);

        $pdf = Pdf::loadView('admin.exports.survey-pdf', compact('survey', 'questionData'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download($this->filename($survey->title) . '.pdf');
    }

    public function excel(Survey $survey)
    {
        $survey->load(['questions.options', 'questions.answers', 'responses', 'category', 'creator']);

        $questionData = $this->buildQuestionData($survey);

        return \Maatwebsite\Excel\Facades\Excel::download(
            new SurveyExport($survey, $questionData),
            $this->filename($survey->title) . '.xlsx'
        );
    }

    private function buildQuestionData(Survey $survey): array
    {
        $data = [];

        foreach ($survey->questions as $question) {
            $type = $question->type;

            // ── Choice questions (single, multi, likert) ──
            if (in_array($type, ['single_choice', 'multi_choice', 'likert'])) {

                $labels = [];
                $values = [];

                // Count per option
                foreach ($question->options as $option) {
                    $optionText = $option->option_text;
                    $count = 0;

                    foreach ($question->answers as $answer) {
                        if ($type === 'single_choice' || $type === 'likert') {
                            // Stored in answer_text
                            if ($answer->answer_text === $optionText) {
                                $count++;
                            }
                        } elseif ($type === 'multi_choice') {
                            // Stored as JSON array in value column
                            $selected = $answer->value;
                            if (is_array($selected) && in_array($optionText, $selected)) {
                                $count++;
                            } elseif (is_string($selected)) {
                                $decoded = json_decode($selected, true);
                                if (is_array($decoded) && in_array($optionText, $decoded)) {
                                    $count++;
                                }
                            }
                        }
                    }

                    $labels[] = $optionText;
                    $values[] = $count;
                }

                if (!empty($labels)) {
                    $data[] = [
                        'text'   => $question->question_text,
                        'type'   => $type,
                        'labels' => $labels,
                        'values' => $values,
                    ];
                }
            }

            // ── Rating / NPS questions ──
            elseif (in_array($type, ['rating', 'nps'])) {
                $ratingValues = $question->answers
                    ->pluck('rating_value')
                    ->filter()
                    ->values();

                if ($ratingValues->isEmpty()) continue;

                $max    = $type === 'nps' ? 10 : 5;
                $labels = [];
                $values = [];

                for ($i = 1; $i <= $max; $i++) {
                    $labels[] = (string) $i;
                    $values[] = $ratingValues->filter(fn($v) => $v == $i)->count();
                }

                $data[] = [
                    'text'    => $question->question_text,
                    'type'    => $type,
                    'labels'  => $labels,
                    'values'  => $values,
                    'average' => round($ratingValues->avg(), 1),
                ];
            }

            // ── Text questions ──
            elseif (in_array($type, ['text_short', 'text_long'])) {
                $responses = $question->answers
                    ->pluck('answer_text')
                    ->filter()
                    ->values()
                    ->toArray();

                if (empty($responses)) continue;

                $data[] = [
                    'text'      => $question->question_text,
                    'type'      => $type,
                    'labels'    => [],
                    'values'    => [],
                    'responses' => $responses,
                ];
            }
        }

        return $data;
    }

    private function filename(string $title): string
    {
        return preg_replace('/[^a-zA-Z0-9_]/', '_', $title) . '_Report';
    }
}