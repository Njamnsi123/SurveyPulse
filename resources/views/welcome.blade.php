<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'SurveyPulse') }} — Welcome</title>
    @vite('resources/css/welcome.css')
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <!-- Background Atmosphere -->
    <div class="bg-atmosphere">
        <div class="bg-orb"></div>
        <div class="bg-orb"></div>
        <div class="bg-orb"></div>
        <div class="grid-overlay"></div>
    </div>

    <!-- Navbar -->
   <nav class="navbar">
    <a class="logo" href="{{ url('/') }}">
        <div class="logo-icon"><i class="fas fa-chart-bar"></i></div>
        <div class="logo-text">{{ config('app.name', 'Survey') }}</div>
    </a>

    <div class="nav-actions">
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                Dashboard
            </a>

            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-ghost">
                    Logout
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}" class="btn btn-ghost">
                <i class="fas fa-arrow-right-to-bracket"></i> Login
            </a>

            <a href="{{ route('register') }}" class="btn btn-primary">
                Register
            </a>
        @endguest
    </div>
</nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-badge">
            <div class="pulse"></div>
            Trusted Survey Platform
        </div>
        <h1 class="hero-title">
            Capture <span class="highlight">Insights</span> That Drive Real Change
        </h1>
        <p class="hero-subtitle">
            SurveyPulse empowers organizations to create meaningful surveys and collect actionable feedback from respondents — all through a seamless, modern platform.
        </p>
       @guest
    <a href="{{ route('register') }}" class="btn btn-primary btn-large">
        <i class="fas fa-rocket"></i> Get Started Free
    </a>
@endguest

@auth
    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-large">
        Go to Dashboard
    </a>
@endauth

<button class="btn btn-secondary btn-large" onclick="scrollToAim()">
    <i class="fas fa-bullseye"></i> Our Mission
</button>
    </section>

    <!-- Aim / Mission Section -->
    <section class="aim-section reveal" id="aim-section">
        <div class="aim-container">
            <p class="section-label">Our Mission</p>
            <h2 class="aim-title">Bridging the gap between organizations and the voices that matter most</h2>
            <p class="aim-text">
                Our aim is to provide a robust, user-friendly platform where administrators can effortlessly create and distribute surveys, while respondents enjoy a smooth, intuitive experience in sharing their opinions. We believe that every voice counts — and the right data, collected the right way, leads to better decisions and stronger outcomes for everyone.
            </p>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon orange">
                        <i class="fas fa-pen-ruler"></i>
                    </div>
                    <h3>Admin-Crafted Surveys</h3>
                    <p>Administrators design and publish surveys with multiple question types, targeting specific groups for precise data collection.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon gold">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Effortless Responses</h3>
                    <p>Respondents browse available surveys, answer questions, and submit feedback through a clean, accessible interface.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon cyan">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3>Powerful Analytics</h3>
                    <p>Real-time dashboards with charts, graphs, and exportable reports turn raw data into clear, actionable insights.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Bar -->
    <section class="stats-bar reveal">
        <div class="stats-container">
            <div class="stat-item">
                <div class="stat-number" data-count="10000">0</div>
                <div class="stat-label">Surveys Created</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="50000">0</div>
                <div class="stat-label">Responses Collected</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" data-count="200">0</div>
                <div class="stat-label">Organizations</div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2026 SurveyPulse. Empowering decisions through data.</p>
    </footer>

    <!-- Login Modal -->
    <div class="modal-overlay" id="login-modal">
        <div class="modal">
            <button class="modal-close" onclick="closeModals()">
                <i class="fas fa-xmark"></i>
            </button>
            <div class="modal-header">
                <h2>Welcome back</h2>
                <p>Sign in to your account</p>
            </div>
            <form id="login-form" onsubmit="handleLogin(event)">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" class="form-input" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="password-wrapper">
                        <input type="password" class="form-input" placeholder="Enter your password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword(this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary form-submit btn-large">
                    <i class="fas fa-arrow-right-to-bracket"></i> Sign In
                </button>
            </form>
            <div class="form-footer">
                Don't have an account? <a onclick="switchModal('register')">Register</a>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal-overlay" id="register-modal">
        <div class="modal">
            <button class="modal-close" onclick="closeModals()">
                <i class="fas fa-xmark"></i>
            </button>
            <div class="modal-header">
                <h2>Create account</h2>
                <p>Join SurveyPulse today</p>
            </div>
            <form id="register-form" onsubmit="handleRegister(event)">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" class="form-input" placeholder="John Doe" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" class="form-input" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select class="form-select" required>
                        <option value="" disabled selected>Select your role</option>
                        <option value="respondent">Respondent</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <div class="password-wrapper">
                        <input type="password" class="form-input" placeholder="Create a strong password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword(this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary form-submit btn-large">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>
            <div class="form-footer">
                Already have an account? <a onclick="switchModal('login')">Sign in</a>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toast-container"></div>

    <script>
    /* ─── Theme Detection ─── */
    if (window.matchMedia && !window.matchMedia('(prefers-color-scheme: dark)').matches) {
        document.documentElement.classList.add('light');
        document.documentElement.classList.remove('dark');
    }

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(event) {
        if (event.matches) {
            document.documentElement.classList.remove('light');
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.add('light');
            document.documentElement.classList.remove('dark');
        }
    });

    /* ─── Smooth Scroll ─── */
    function scrollToAim() {
        const aimSection = document.getElementById('aim-section');
        if (aimSection) {
            aimSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    /* ─── Scroll Reveal Animation ─── */
    function handleReveal() {
        const reveals = document.querySelectorAll('.reveal');
        reveals.forEach(function(el) {
            const rect = el.getBoundingClientRect();
            if (rect.top < window.innerHeight - 80) {
                el.classList.add('visible');
            }
        });
    }

    window.addEventListener('scroll', handleReveal);
    window.addEventListener('load', handleReveal);

    /* ─── Counter Animation ─── */
    function animateCounters() {
        const counters = document.querySelectorAll('[data-count]');

        counters.forEach(function(counter) {
            const target = parseInt(counter.getAttribute('data-count'), 10);
            const duration = 2000;
            let startTime = null;

            function step(timestamp) {
                if (!startTime) startTime = timestamp;

                const progress = Math.min((timestamp - startTime) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = Math.floor(eased * target);

                counter.textContent = current.toLocaleString() + '+';

                if (progress < 1) {
                    requestAnimationFrame(step);
                }
            }

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        requestAnimationFrame(step);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });

            observer.observe(counter);
        });
    }

    animateCounters();
</script>
@yield('content')
</body>
</html>