<?php

namespace App\Services;

use App\Models\Survey;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SurveyExport;

class ExportService
{
    /**
     * Export survey responses as a PDF.
     * Requires: barryvdh/laravel-dompdf
     * Install: composer require barryvdh/laravel-dompdf
     */
    public function exportPdf(Survey $survey)
    {
        $survey->load([
            'questions.options',
            'questions.answers',
            'responses',
        ]);

        $pdf = Pdf::loadView('admin.exports.survey-pdf', [
            'survey' => $survey,
        ]);

        return $pdf->download($survey->title . '-responses.pdf');
    }




    //  Export survey responses as Excel.
    //  Requires: maatwebsite/excel
    //  Install: composer require maatwebsite/excel



    public function exportExcel(Survey $survey)
    {
        $survey->load([
            'questions.options',
            'questions.answers',
            'responses',
        ]);

        return Excel::download(
            new SurveyExport($survey, $survey->questions->toArray()),
            $survey->title . '-responses.xlsx'
        );
    }
}