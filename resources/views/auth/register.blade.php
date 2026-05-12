<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register {{ config('app.name', 'SurveyPulse') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,400&family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="bg-noise"></div>
<div class="bg-glow bg-glow-1"></div>
<div class="bg-glow bg-glow-2"></div>

<div class="auth-wrap">
    <div class="auth-card">

        <a href="{{ url('/') }}" class="auth-brand">
            <div class="auth-brand-icon"><i class="fas fa-chart-line"></i></div>
            <span class="auth-brand-name">SurveyPulse</span>
        </a>

        <h1 class="auth-title">Create your account</h1>
        <p class="auth-sub">Join SurveyPulse and start sharing your feedback</p>

        @if ($errors->any())
        <div class="auth-alert">
            <i class="fas fa-circle-exclamation"></i> {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="auth-field">
                <label class="auth-label" for="name">Full Name</label>
                <input
                    class="auth-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                    type="text" id="name" name="name"
                    value="{{ old('name') }}"
                    placeholder="Njamsi Blaise"
                    required autofocus autocomplete="name">
                @error('name')
                <p class="auth-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-field">
                <label class="auth-label" for="email">Email Address</label>
                <input
                    class="auth-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                    type="email" id="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="you@example.com"
                    required autocomplete="username">
                @error('email')
                <p class="auth-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-field">
                <label class="auth-label" for="password">Password</label>
                <div class="auth-pw-wrap">
                    <input
                        class="auth-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                        type="password" id="password" name="password"
                        placeholder="Create a strong password"
                        required autocomplete="new-password">
                    <button type="button" class="auth-pw-toggle" onclick="togglePw('password',this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password')
                <p class="auth-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-field">
                <label class="auth-label" for="password_confirmation">Confirm Password</label>
                <div class="auth-pw-wrap">
                    <input
                        class="auth-input"
                        type="password" id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Repeat your password"
                        required autocomplete="new-password">
                    <button type="button" class="auth-pw-toggle" onclick="togglePw('password_confirmation',this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="auth-submit">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>

        <p class="auth-footer-note">
            Already have an account? <a href="{{ route('login') }}">Sign in</a>
        </p>

    </div>
</div>

<script>
function togglePw(id, btn) {
    var input = document.getElementById(id);
    var icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>