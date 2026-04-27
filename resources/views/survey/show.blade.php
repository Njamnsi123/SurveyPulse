@extends('layouts.user')

@section('page_title', $survey->title)

@section('content')

<div class="view active" id="viewSurvey">
  <div class="survey-view">

    <div class="survey-topbar">
      <button class="btn-exit" id="btnExit" title="Exit survey">
        <i class="fas fa-xmark"></i>
      </button>
      <div class="topbar-center">
        <div class="survey-name" id="surveyName">{{ $survey->title }}</div>
        <div class="survey-counter" id="surveyCounter"></div>
      </div>
      <div class="topbar-right">
        <div class="autosave-indicator" id="autosave">
          <i class="fas fa-check-circle"></i> Saved
        </div>
        <div class="time-remaining" id="timeRemaining">
          <i class="fas fa-clock"></i> <span></span>
        </div>
      </div>
    </div>

    <div class="progress-track-full">
      <div class="progress-fill-full" id="progressFill" style="width:0%"></div>
    </div>

    <div class="question-area" id="questionArea"></div>

    <div class="survey-nav" id="surveyNav">
      <button class="btn-nav btn-prev" id="btnPrev" onclick="goQuestion(-1)">
        <i class="fas fa-arrow-left"></i> Back
      </button>
      <div class="nav-dots" id="navDots"></div>
      <button class="btn-nav btn-next" id="btnNext" onclick="goQuestion(1)">
        Next <i class="fas fa-arrow-right"></i>
      </button>
    </div>

  </div>
</div>

@endsection

@push('scripts')
<script>
window.CURRENT_SURVEY = {
    id:          {{ $survey->id }},
    title:       @json($survey->title),
    submitUrl:   "{{ route('surveys.submit', $survey->id) }}",
    thankyouUrl: "{{ route('surveys.thankyou', $survey->id) }}",
    questions:   @json($questionsData)
};

document.addEventListener('DOMContentLoaded', function() {
    startSurveyFromData(window.CURRENT_SURVEY);
});
</script>
@endpush