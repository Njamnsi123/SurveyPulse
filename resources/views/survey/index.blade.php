@extends('layouts.user')

@section('page_title', 'Available Surveys')

@section('content')

<div class="view active" id="viewList">

  <header class="list-header">
    <div class="header-row">
      <div>
        <div class="brand">
          <div class="brand-icon"><i class="fas fa-chart-line"></i></div>
          <span class="brand-name">SurveyPulse</span>
        </div>
        <p class="header-greeting" id="greeting"></p>
      </div>
      <div class="header-stats" id="headerStats"></div>
    </div>

    <div class="controls-row">
      <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" placeholder="Search surveys..." oninput="filterSurveys()">
      </div>
      <div class="filter-tabs" id="filterTabs"></div>
    </div>

    <div class="user-nav">
      <a href="{{ route('surveys.mine') }}" class="user-nav-link">
        <i class="fas fa-history"></i> My Responses
      </a>
      <form method="POST" action="{{ route('logout') }}" style="display:inline">
        @csrf
        <button type="submit" class="user-nav-link btn-logout">
          <i class="fas fa-sign-out-alt"></i> Logout
        </button>
      </form>
    </div>
  </header>

  <main class="survey-grid" id="surveyGrid"></main>

  <div class="empty-state" id="emptyState" style="display:none">
    <div class="empty-icon"><i class="fas fa-inbox"></i></div>
    <h3 class="empty-title">No surveys found</h3>
    <p class="empty-desc">Try a different search term or filter</p>
  </div>

</div>

@endsection

@push('scripts')
<script>
window.SURVEYS = @json($surveysJson);
initSurveyList();
</script>
@endpush