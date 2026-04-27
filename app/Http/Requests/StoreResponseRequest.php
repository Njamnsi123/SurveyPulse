<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreResponseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // users and guests with anonymous surveys
    }

    public function rules(): array
    {
        return [
            'answers'            => 'required|array',
            'answers.*'          => 'nullable',
            'time_taken'         => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'answers.required' => 'You must answer at least one question.',
        ];
    }
}
