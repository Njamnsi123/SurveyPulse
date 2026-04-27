<?php

namespace App\Exports;

use App\Models\Survey;

use Maatwebsite\Excel\Concerns\FromCollection;

use Maatwebsite\Excel\Concerns\WithHeadings;

class SurveyExport implements FromCollection, WithHeadings

{

    protected $survey;

    public function __construct(Survey $survey)

    {

        $this->survey = $survey;
    }

    public function headings(): array

    {

        $headings = ['Response ID'];

        foreach ($this->survey->questions as $question) {

            $headings[] = $question->question_text;
        }

        return $headings;
    }

    public function collection()

    {

        $data = [];

        foreach ($this->survey->responses as $response) {

            $row = [$response->id];

            foreach ($this->survey->questions as $question) {

                $answer = $response->answers->where('question_id', $question->id)->first();

                $row[] = $answer ? $answer->answer_text : '';
            }

            $data[] = $row;
        }

        return collect($data);
    }
}