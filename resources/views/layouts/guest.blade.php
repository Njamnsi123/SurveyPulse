<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
body {
    margin: 0;
    font-family: 'DM Sans', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color: white;
}

.auth-container {
    display: flex;
    min-height: 100vh;
}

/* LEFT SIDE */
.auth-left {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 80px;
    background: linear-gradient(135deg, #1e293b, #0f172a);
}

.auth-left h1 {
    font-size: 42px;
    margin-bottom: 15px;
}

.auth-left p {
    font-size: 18px;
    color: #94a3b8;
    max-width: 400px;
}

/* RIGHT SIDE */
.auth-right {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
}

.auth-card {
    width: 420px;
    padding: 40px;
    border-radius: 20px;
    background: rgba(30, 41, 59, 0.95);
    box-shadow: 0 30px 60px rgba(0,0,0,0.5);
    backdrop-filter: blur(12px);
}

.card-header h2 {
    margin: 0 0 5px;
}

.card-header p {
    color: #94a3b8;
    margin-bottom: 30px;
}

.form-group {
    margin-bottom: 20px;
}

label {
    font-size: 14px;
    display: block;
    margin-bottom: 6px;
}

input {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    background: #0f172a;
    color: white;
}

input:focus {
    outline: 2px solid #f59e0b;
}

.password-wrapper {
    position: relative;
}

.password-toggle {
    position: absolute;
    right: 12px;
    top: 10px;
    border: none;
    background: none;
    color: #94a3b8;
    cursor: pointer;
}

.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    font-size: 14px;
    color: #cbd5e1;
}

.forgot {
    color: #f59e0b;
    text-decoration: none;
}

.btn-primary {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(90deg, #f59e0b, #f97316);
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    opacity: 0.9;
}

.error {
    color: #f87171;
    font-size: 13px;
    margin-top: 5px;
}

.status-message {
    background: #14532d;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.auth-footer {
    margin-top: 25px;
    text-align: center;
    color: #94a3b8;
}

.auth-footer a {
    color: #f59e0b;
    text-decoration: none;
}

/* Responsive */
@media(max-width: 900px) {
    .auth-left {
        display: none;
    }

    .auth-right {
        flex: 1;
    }
}
</style>
    </head>
   <body>
    <div class="auth-wrapper">
        @yield('content')
    </div>
</body>
</html>
