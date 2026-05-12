<?php

namespace App\Exports;

use App\Models\Survey;
use App\Exports\Sheets\SurveySummarySheet;
use App\Exports\Sheets\SurveyQuestionSheet;
use App\Exports\Sheets\SurveyResponsesSheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SurveyExport implements WithMultipleSheets
{
    public function __construct(
        protected Survey $survey,
        protected array  $questionData
    ) {}

    public function sheets(): array
    {
        return [
            new SurveySummarySheet($this->survey),
            new SurveyQuestionSheet($this->questionData),
            new SurveyResponsesSheet($this->survey),
        ];
    }
}