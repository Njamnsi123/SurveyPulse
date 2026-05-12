<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SurveyQuestionSheet implements FromArray, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(protected array $questionData) {}

    public function title(): string
    {
        return 'Question Breakdown';
    }

    public function array(): array
    {
        $rows = [];

        foreach ($this->questionData as $i => $qd) {
            $type  = $qd['type'] ?? 'single_choice';
            $total = array_sum($qd['values'] ?? []);

            // Question header row
            $rows[] = ['Q' . ($i + 1) . ': ' . $qd['text'], '', '', '', ''];

            // ── Choice types ──
            if (in_array($type, ['single_choice', 'multi_choice', 'likert'])) {
                $rows[] = ['Option', 'Count', 'Percentage', '', ''];
                foreach ($qd['labels'] as $j => $label) {
                    $count = $qd['values'][$j] ?? 0;
                    $pct   = $total > 0 ? round(($count / $total) * 100, 1) . '%' : '0%';
                    $rows[] = [$label, $count, $pct, '', ''];
                }
                $rows[] = ['TOTAL', $total, '100%', '', ''];
            }

            // ── Rating / NPS ──
            elseif (in_array($type, ['rating', 'nps'])) {
                $rows[] = ['Score', 'Count', 'Percentage', '', ''];
                foreach ($qd['labels'] as $j => $label) {
                    $count = $qd['values'][$j] ?? 0;
                    $pct   = $total > 0 ? round(($count / $total) * 100, 1) . '%' : '0%';
                    $rows[] = [$label, $count, $pct, '', ''];
                }
                $rows[] = ['TOTAL RESPONSES', $total, '', '', ''];
                $rows[] = ['AVERAGE SCORE', $qd['average'] ?? '—', '', '', ''];
            }

            // ── Text responses ──
            elseif (in_array($type, ['text_short', 'text_long'])) {
                $responses = $qd['responses'] ?? [];
                $rows[] = ['Response #', 'Answer', '', '', ''];
                foreach ($responses as $k => $resp) {
                    $rows[] = [$k + 1, $resp, '', '', ''];
                }
                if (empty($responses)) {
                    $rows[] = ['—', 'No responses yet', '', '', ''];
                }
            }

            // Empty spacer row between questions
            $rows[] = ['', '', '', '', ''];
        }

        if (empty($this->questionData)) {
            $rows[] = ['No question data available yet.'];
        }

        return $rows;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 50,
            'B' => 15,
            'C' => 15,
        ];
    }

    public function styles(Worksheet $sheet): void
    {
        $rowIndex = 1;

        foreach ($this->questionData as $i => $qd) {
            $type = $qd['type'] ?? 'single_choice';

            // Style question header row — purple background
            $sheet->getStyle('A' . $rowIndex . ':E' . $rowIndex)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '6366F1']],
            ]);
            $rowIndex++;

            // Style column header row — light purple
            $sheet->getStyle('A' . $rowIndex . ':C' . $rowIndex)->applyFromArray([
                'font' => ['bold' => true],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EEF0FF']],
            ]);
            $rowIndex++;

            // Data rows
            if (in_array($type, ['single_choice', 'multi_choice', 'likert'])) {
                $rowIndex += count($qd['labels']);
                // TOTAL row
                $sheet->getStyle('A' . $rowIndex . ':C' . $rowIndex)->applyFromArray([
                    'font' => ['bold' => true],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F0F0FF']],
                ]);
                $rowIndex++;
            } elseif (in_array($type, ['rating', 'nps'])) {
                $rowIndex += count($qd['labels']);
                // TOTAL and AVERAGE rows
                $sheet->getStyle('A' . $rowIndex . ':C' . $rowIndex)->applyFromArray(['font' => ['bold' => true]]);
                $rowIndex++;
                $sheet->getStyle('A' . $rowIndex . ':C' . $rowIndex)->applyFromArray(['font' => ['bold' => true, 'color' => ['rgb' => '6366F1']]]);
                $rowIndex++;
            } elseif (in_array($type, ['text_short', 'text_long'])) {
                $rowIndex += max(1, count($qd['responses'] ?? []));
            }

            // Spacer row
            $rowIndex++;
        }
    }
}