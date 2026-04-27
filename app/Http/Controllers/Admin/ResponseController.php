<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResponseController extends Controller
{
    public function submit(Request $request, $id)
    {
        $survey = Survey::with('questions')->findOrFail($id);

        $request->validate([
            'answers' => 'required|array',
        ]);

        // Step 1: Create the response record
        $response = \App\Models\Responses::create([
            'survey_id'    => $survey->id,
            'user_id'      => Auth::id(),
            'is_completed' => true,
            'submitted_at' => now(),
        ]);

        // Step 2: Save each answer linked to the response
        foreach ($request->answers as $questionId => $value) {
            if ($value === null || $value === '') continue;

            Answer::create([
                'response_id' => $response->id,
                'question_id' => $questionId,
                'answer_text' => is_array($value) ? null : $value,
                'value'       => is_array($value) ? $value : null,
            ]);
        }

        return response()->json(['success' => true]);
    }
}
