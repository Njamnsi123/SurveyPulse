<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SurveyPulse — @yield('page_title', 'Surveys')</title>

    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;0,9..144,800;1,9..144,400&family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- USER CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')
</head>
<body>

<div class="bg-noise"></div>
<div class="bg-glow bg-glow-1"></div>
<div class="bg-glow bg-glow-2"></div>
<div class="toast-container" id="toastContainer"></div>

@yield('content')

{{-- Global JS variables --}}
<script>
window.APP = {
    csrfToken: '{{ csrf_token() }}',
    user: {
        name: '{{ addslashes(auth()->user()->name ?? "Guest") }}',
        department: '{{ addslashes(auth()->user()->department ?? "") }}'
    },
    routes: {
        surveysIndex: '{{ route("surveys.index") }}'
    }
};
</script>

{{-- Shared survey JS --}}
<script src="{{ asset('js/user/survey.js') }}"></script>

@stack('scripts')
</body>
</html>