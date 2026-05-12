<?php

namespace App\Exports\Sheets;

use App\Models\Survey;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class SurveySummarySheet implements FromArray, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(protected Survey $survey) {}

    public function title(): string
    {
        return 'Summary';
    }

    public function array(): array
    {
        $s = $this->survey;

        return [
            ['SurveyPulse — Survey Report'],
            [],
            ['Field', 'Value'],
            ['Title',             $s->title],
            ['Description',       $s->description ?? '—'],
            ['Status',            ucfirst($s->status)],
            ['Category',          $s->category->name ?? 'N/A'],
            ['Created By',        $s->creator->name ?? 'Admin'],
            [],
            ['Field', 'Value'],
            ['Total Responses',   $s->total_responses],
            ['Max Responses',     $s->max_responses ?? 'Unlimited'],
            ['Completion Rate',   $s->completionRate() . '%'],
            ['Total Questions',   $s->questions->count()],
            [],
            ['Field', 'Value'],
            ['Start Date',        $s->start_date?->format('Y-m-d') ?? 'N/A'],
            ['End Date',          $s->end_date?->format('Y-m-d') ?? 'N/A'],
            ['Anonymous',         $s->is_anonymous ? 'Yes' : 'No'],
            [],
            ['Generated', now()->format('Y-m-d H:i')],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 25,
            'B' => 50,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            // Report title
            1 => [
                'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => '6366F1']],
            ],
            // Section headers
            3  => ['font' => ['bold' => true], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EEF0FF']]],
            10 => ['font' => ['bold' => true], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EEF0FF']]],
            16 => ['font' => ['bold' => true], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EEF0FF']]],
        ];
    }
}