<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSurveyRequest;
use App\Http\Requests\UpdateSurveyRequest;
use App\Models\Survey;
use App\Models\Category;
use App\Services\SurveyService;

class SurveyController extends Controller
{
    public function __construct(protected SurveyService $surveyService) {}

    /**
     * List all surveys with filters.
     */
    public function index()
    {
        $surveys = Survey::with(['category', 'creator'])
            ->withCount('responses')
            ->latest()
            ->paginate(10);

        return view('admin.surveys.index', compact('surveys'));
    }

    /**
     * Show the survey builder form.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.surveys.builder', compact('categories'));
    }

    /**
     * Save a new survey.
     */
    public function store(StoreSurveyRequest $request)
    {
        $survey = $this->surveyService->create($request->validated());

        return response()->json([
            'success' => true,
            'survey'  => $survey,
            'redirect' => route('admin.surveys.index'),
        ]);
    }

    /**
     * Show a single survey detail page.
     */
    public function show(Survey $survey)
    {
        $survey->load([
            'questions.options',
            'responses',
            'category',
            'creator',
        ]);

        return view('admin.surveys.show', compact('survey'));
    }

    /**
     * Load the edit form with existing survey data.
     */
    public function edit(Survey $survey)
    {
        $survey->load('questions.options');
        $categories = Category::orderBy('name')->get();
        $questions  = $survey->questions()->with('options')->orderBy('order')->get();

        return view('admin.surveys.edit', compact('survey', 'categories', 'questions'));
    }

    /**
     * Update an existing survey.
     */
    public function update(UpdateSurveyRequest $request, Survey $survey)
    {
        $updated = $this->surveyService->update($survey, $request->validated());

        return response()->json([
            'success' => true,
            'survey'  => $updated,
        ]);
    }

    /**
     * Soft delete a survey.
     */
    public function destroy(Survey $survey)
    {
        $this->surveyService->delete($survey);

        return redirect()
            ->route('admin.surveys.index')
            ->with('success', 'Survey deleted.');
    }
}