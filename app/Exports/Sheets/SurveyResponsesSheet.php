<?php

namespace App\Exports\Sheets;

use App\Models\Survey;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SurveyResponsesSheet implements FromArray, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(protected Survey $survey) {}

    public function title(): string
    {
        return 'Raw Responses';
    }

    public function array(): array
    {
        $survey = $this->survey;
        $survey->loadMissing(['questions', 'responses.answers']);

        $questions = $survey->questions->sortBy('order');

        // Build header row
        $headers = ['Response #', 'Submitted At', 'Time Taken (s)', 'Completed'];
        foreach ($questions as $q) {
            $headers[] = $q->question_text;
        }

        $rows = [$headers];

        foreach ($survey->responses as $i => $response) {
            $row = [
                $i + 1,
                $response->submitted_at?->format('Y-m-d H:i') ?? '—',
                $response->time_taken ?? '—',
                $response->is_completed ? 'Yes' : 'No',
            ];

            foreach ($questions as $q) {
                $answer = $response->answers->firstWhere('question_id', $q->id);

                if (!$answer) {
                    $row[] = '—';
                    continue;
                }

                if ($answer->rating_value !== null) {
                    $row[] = $answer->rating_value;
                } elseif (!empty($answer->value)) {
                    $val = $answer->value;
                    $row[] = is_array($val) ? implode(', ', $val) : $val;
                } else {
                    $row[] = $answer->answer_text ?? '—';
                }
            }

            $rows[] = $row;
        }

        if (count($rows) === 1) {
            $rows[] = array_fill(0, count($headers), '—');
            $rows[1][0] = 'No responses yet';
        }

        return $rows;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 14,
            'B' => 18,
            'C' => 16,
            'D' => 12,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '6366F1']],
            ],
        ];
    }
}