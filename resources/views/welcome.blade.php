<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'SurveyPulse') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;0,9..144,800;1,9..144,400&family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>

<div class="bg-noise"></div>
<div class="bg-glow bg-glow-1"></div>
<div class="bg-glow bg-glow-2"></div>

<!-- Navbar -->
<nav class="w-nav">
    <a href="{{ url('/') }}" class="w-logo">
        <div class="w-logo-icon"><i class="fas fa-chart-line"></i></div>
        <span class="w-logo-name">SurveyPulse</span>
    </a>
    <div class="w-nav-links">
        @auth
            <a href="{{ route('dashboard') }}" class="w-btn w-btn-primary">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="w-btn w-btn-ghost">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="w-btn w-btn-ghost">Login</a>
            <a href="{{ route('register') }}" class="w-btn w-btn-primary">Get Started</a>
        @endauth
    </div>
</nav>

<!-- Hero -->
<section class="w-hero">
    <div class="w-hero-badge">
        <span class="w-pulse"></span> Live Platform
    </div>
    <h1 class="w-hero-title">
        Your voice shapes<br><span class="w-hero-accent">better decisions</span>
    </h1>
    <p class="w-hero-sub">
        SurveyPulse connects organizations with the people who matter most. Complete surveys, share feedback, and help drive real change.
    </p>
    <div class="w-hero-actions">
        @auth
            <a href="{{ route('dashboard') }}" class="w-cta-btn">
                Go to Dashboard <i class="fas fa-arrow-right"></i>
            </a>
        @else
            <a href="{{ route('register') }}" class="w-cta-btn">
                Get Started Free <i class="fas fa-arrow-right"></i>
            </a>
            <a href="{{ route('login') }}" class="w-ghost-btn">Sign In</a>
        @endauth
    </div>
</section>

<!-- Features -->
<section class="w-features reveal">
    <div class="w-features-inner">
        <p class="w-section-label">How It Works</p>
        <h2 class="w-section-title">Simple for everyone</h2>

        <div class="w-cards">

            <div class="w-card">
                <div class="w-card-icon" style="background:rgba(52,211,153,0.12);color:var(--accent)">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h3>Browse Surveys</h3>
                <p>See all surveys available to you. Filter by category or search by keyword.</p>
            </div>

            <div class="w-card">
                <div class="w-card-icon" style="background:rgba(251,191,36,0.12);color:var(--gold)">
                    <i class="fas fa-pen-to-square"></i>
                </div>
                <h3>Answer Questions</h3>
                <p>Go through surveys question by question. Rate, choose, or type your answers at your own pace with autosave.</p>
            </div>

            <div class="w-card">
                <div class="w-card-icon" style="background:rgba(167,139,250,0.12);color:var(--purple)">
                    <i class="fas fa-paper-plane"></i>
                </div>
                <h3>Submit & Done</h3>
                <p>Review your answers before submitting. Your responses are saved immediately and contribute to real outcomes.</p>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="w-cta reveal">
    <h2>Ready to make your voice heard?</h2>
    <p>Join and start completing surveys today.</p>
    @guest
    <a href="{{ route('register') }}" class="w-cta-btn">
        Create Your Account <i class="fas fa-arrow-right"></i>
    </a>
    @endguest
    @auth
    <a href="{{ route('surveys.index') }}" class="w-cta-btn">
        Browse Surveys <i class="fas fa-arrow-right"></i>
    </a>
    @endauth
</section>

<!-- Footer -->
<footer class="w-footer">
    <div class="w-logo" style="margin-bottom:0">
        <div class="w-logo-icon" style="width:30px;height:30px;font-size:13px"><i class="fas fa-chart-line"></i></div>
        <span class="w-logo-name" style="font-size:15px">SurveyPulse</span>
    </div>
    <p style="font-size:13px;color:var(--text-3)">&copy; {{ date('Y') }} SurveyPulse. Empowering decisions through data.</p>
</footer>

<script>
function handleReveal() {
    document.querySelectorAll('.reveal').forEach(function(el) {
        if (el.getBoundingClientRect().top < window.innerHeight - 80) {
            el.classList.add('visible');
        }
    });
}
window.addEventListener('scroll', handleReveal);
window.addEventListener('load', handleReveal);
</script>
</body>
</html>