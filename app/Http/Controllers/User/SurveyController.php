<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Http\Requests\StoreResponseRequest;
use App\Services\ResponseService;
use Illuminate\Support\Facades\Auth;

class SurveyController extends Controller
{
    public function __construct(protected ResponseService $responseService) {}

    public function index()
    {
        $user = Auth::user();

        $completedIds = Auth::user()
            ->responses()
            ->where('is_completed', true)
            ->pluck('survey_id')
            ->toArray();

        $surveys = Survey::whereIn('status', ['active', 'scheduled', 'closed'], 'and', false)
            ->where(function ($query) use ($user) {
                $query->whereDoesntHave('targets')
                    ->orWhereHas('targets', function ($query) use ($user) {
                        $query->where('department', $user->department ?? '');
                    });
            })
            ->with(['category', 'creator'])
            ->withCount('questions')
            ->latest()
            ->get();

        $surveysJson = $surveys->map(fn($s) => [
            'id'            => $s->id,
            'title'         => $s->title,
            'description'   => $s->description ?? '',
            'category'      => $s->category->name ?? 'General',
            'estimatedMin'  => max(1, (int) ceil($s->questions_count * 0.5)),
            'responses'     => $s->total_responses,
            'maxResponses'  => $s->max_responses ?? 0,
            'status'        => $s->status,
            'deadline'      => $s->end_date?->format('M d, Y') ?? 'No deadline',
            'author'        => $s->creator->name ?? 'Admin',
            'questionCount' => $s->questions_count,
            'url'           => route('surveys.show', $s->id),
            'alreadyDone'   => in_array($s->id, $completedIds),
        ])->values()->toArray();

        return view('survey.index', compact('surveysJson'));
    }

    public function show(Survey $survey)
    {
        abort_unless($survey->isActive(), 403, 'This survey is not available.');

        if ($this->responseService->alreadySubmitted($survey)) {
            return redirect()
                ->route('surveys.thankyou', $survey)
                ->with('info', 'You already submitted this survey.');
        }

        $survey->load('questions.options');

        // Build questions array in PHP — never inside @json() with closures
        $questionsData = $survey->questions->map(function ($q) {
            return [
                'id'          => $q->id,
                'type'        => str_replace('_', '-', $q->type),
                'text'        => $q->question_text,
                'required'    => (bool) $q->is_required,
                'options'     => $q->options->pluck('option_text')->values()->toArray(),
                'maxRating'   => 5,
                'scale'       => ['Strongly Disagree', 'Disagree', 'Neutral', 'Agree', 'Strongly Agree'],
                'emojis'      => ['😞', '😕', '😐', '🙂', '😄'],
                'placeholder' => '',
                'maxLength'   => 500,
                'min'         => 0,
                'max'         => 10,
                'step'        => 1,
                'unit'        => '',
                'defaultVal'  => 5,
            ];
        })->values()->toArray();

        return view('survey.show', compact('survey', 'questionsData'));
    }

    public function submit(StoreResponseRequest $request, Survey $survey)
    {
        abort_unless($survey->isActive(), 403, 'This survey is closed.');

        if ($this->responseService->alreadySubmitted($survey)) {
            return response()->json([
                'success' => false,
                'message' => 'You already submitted this survey.',
            ], 422);
        }

        $this->responseService->submit(
            $survey,
            $request->answers,
            $request->time_taken
        );

        return response()->json([
            'success'  => true,
            'redirect' => route('surveys.thankyou', $survey),
        ]);
    }

    public function thankyou(Survey $survey)
    {
        $survey->load('questions');
        return view('survey.thankyou', compact('survey'));
    }

    public function mySurveys()
    {
        $responses = Auth::user()
            ->responses()
            ->with(['survey', 'answers'])
            ->latest()
            ->paginate(10);

        return view('survey.mine', compact('responses'));
    }
}