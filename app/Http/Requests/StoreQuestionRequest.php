<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'question_text'  => 'required|string',
            'type'           => 'required|in:single_choice,multi_choice,rating,nps,text_short,text_long,likert',
            'is_required'    => 'boolean',
            'order'          => 'nullable|integer|min:0',
            'options'        => 'required_if:type,single_choice,multi_choice,likert|array|min:1',
            'options.*'      => 'string',
        ];
    }
}
