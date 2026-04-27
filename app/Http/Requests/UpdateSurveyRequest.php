<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSurveyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'title'                     => 'sometimes|required|string|max:255',
            'description'               => 'nullable|string',
            'category_id'               => 'nullable|exists:categories,id',
            'status'                    => 'sometimes|required|in:draft,scheduled,active,closed',
            'start_date'                => 'nullable|date',
            'end_date'                  => 'nullable|date|after_or_equal:start_date',
            'max_responses'             => 'nullable|integer|min:1',
            'is_anonymous'              => 'boolean',
            'structure'                 => 'sometimes|array|min:1',
            'structure.*.text'          => 'required_with:structure|string',
            'structure.*.type'          => 'required_with:structure|in:single_choice,multi_choice,rating,nps,text_short,text_long,likert',
            'structure.*.required'      => 'boolean',
            'structure.*.options'       => 'nullable|array',
            'structure.*.options.*'     => 'string',
        ];
    }
}
