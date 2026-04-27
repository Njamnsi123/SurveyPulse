<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSurveyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'title'                     => 'required|string|max:255',
            'description'               => 'nullable|string',
            'category_id'               => 'nullable|exists:categories,id',
            'status'                    => 'required|in:draft,scheduled,active,closed',
            'start_date'                => 'nullable|date',
            'end_date'                  => 'nullable|date|after_or_equal:start_date',
            'max_responses'             => 'nullable|integer|min:1',
            'is_anonymous'              => 'boolean',
            'structure'                 => 'required|array|min:1',
            'structure.*.text'          => 'required|string',
            'structure.*.type' => 'required|in:single-choice,multi-choice,single_choice,multi_choice,rating,nps,text-short,text-long,text_short,text_long,likert',
            'structure.*.required'      => 'boolean',
            'structure.*.options'       => 'nullable|array',
            'structure.*.options.*'     => 'string',
        ];
    }

    public function messages(): array
    {
        return [
            'structure.required'        => 'Add at least one question.',
            'structure.*.text.required' => 'Each question must have text.',
            'structure.*.type.in'       => 'Invalid question type.',
            'end_date.after_or_equal'   => 'End date must be on or after start date.',
        ];
    }
}