@extends('layouts.guest')

@section('content')
<div class="auth-container">

    <!-- Left Branding Section -->
    <div class="auth-left">
        <h1>SurveyPulse</h1>
        <p>Gain powerful insights. Make smarter decisions.</p>
    </div>

    <!-- Right Login Card -->
    <div class="auth-right">
        <div class="auth-card">

            <div class="card-header">
                <h2>Welcome Back</h2>
                <p>Sign in to continue</p>
            </div>

            @if (session('status'))
                <div class="status-message">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus>
                    @error('email')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label>Password</label>
                    <div class="password-wrapper">
                        <input type="password"
                               name="password"
                               id="password"
                               required>
                        <button type="button" onclick="togglePassword()" class="password-toggle">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Remember + Forgot -->
                <div class="form-options">
                    <label class="remember">
                        <input type="checkbox" name="remember">
                        Remember me
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-primary">
                    Sign In
                </button>

            </form>

            <div class="auth-footer">
                Don’t have an account?
                <a href="{{ route('register') }}">Create one</a>
            </div>

        </div>
    </div>

</div>

<script>
function togglePassword() {
    const password = document.getElementById('password');
    const icon = document.getElementById('toggleIcon');

    if (password.type === "password") {
        password.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        password.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    }
}
</script>
@endsection