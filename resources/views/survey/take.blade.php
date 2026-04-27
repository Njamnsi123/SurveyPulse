@extends('layouts.user')

@section('content')

<div class="view active" id="viewSurvey">

  <div class="survey-view">

    <!-- TOP BAR -->
    <div class="survey-topbar">
      <button onclick="window.location.href='/surveys'" class="btn-exit">
        <i class="fas fa-xmark"></i>
      </button>

      <div class="topbar-center">
        <div class="survey-name" id="surveyName"></div>
        <div class="survey-counter" id="surveyCounter"></div>
      </div>

      <div class="topbar-right">
        <div class="autosave-indicator">
          <i class="fas fa-check-circle"></i> Saved
        </div>
      </div>
    </div>

    <!-- PROGRESS -->
    <div class="progress-track-full">
      <div class="progress-fill-full" id="progressFill"></div>
    </div>

    <!-- QUESTIONS -->
    <div id="questionArea"></div>

    <!-- NAV -->
    <div class="survey-nav">
      <button onclick="goPrev()">Prev</button>
      <button onclick="goNext()">Next</button>
    </div>

  </div>

</div>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    startSurvey({{ $id }});
  });
</script>

@endsection