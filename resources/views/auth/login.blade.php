@extends('layouts.auth')

@section('content')
<div class="login-container">
    <div class="login-wrapper">
        {{-- Left Side - Brand Section --}}
        <div class="brand-section">
            <div class="brand-content">
                <div class="coffee-illustration">
                    <i class="bi bi-cup-hot-fill coffee-icon"></i>
                    <div class="coffee-beans">
                        <i class="bi bi-circle-fill bean"></i>
                        <i class="bi bi-circle-fill bean"></i>
                        <i class="bi bi-circle-fill bean"></i>
                    </div>
                    <div class="steam">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
                <h2 class="brand-title">find coffee</h2>
                <p class="brand-subtitle">find the best coffee to accompany your days</p>
            </div>
        </div>

        {{-- Right Side - Login Form --}}
        <div class="form-section">
            <div class="form-content">
                <div class="logo-icon">
                    <i class="bi bi-cup-hot-fill"></i>
                </div>
                
                <h3 class="welcome-text">
                    Welcome Back, <span class="highlight">Please login to your account</span>
                </h3>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input 
                            id="email"
                            type="email"
                            class="form-input @error('email') is-invalid @enderror"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="dhanisign@profile.com"
                            required 
                            autofocus
                        >
                        @error('email')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="password-wrapper">
                            <input 
                                id="password"
                                type="password"
                                class="form-input @error('password') is-invalid @enderror"
                                name="password"
                                placeholder="••••••••"
                                required
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword()">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Remember + Forgot --}}
                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" id="remember" name="remember" class="checkbox-input">
                            <label for="remember" class="checkbox-label">Remember me</label>
                        </div>
                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                        @endif
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="btn-signin">
                        Sign in
                    </button>

                    {{-- Divider --}}
                    <div class="divider">
                        <span>or</span>
                    </div>

                    {{-- Google Sign In --}}
                    <button type="button" class="btn-google">
                        <i class="bi bi-google"></i>
                        Sign in with Google
                    </button>

                    {{-- Register Link --}}
                    @if(Route::has('register'))
                        <div class="register-link">
                            New Coffeelover? <a href="{{ route('register') }}">Create Account</a>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: #2a2a2a;
    overflow: hidden;
}

.login-container {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: conic-gradient(
        from 0deg,
        rgb(42,42,42),
        rgba(51, 51, 51, 1),
        rgb(42,42,42),
        rgba(51, 51, 51, 1)
    );
}


.login-wrapper {
    display: flex;
    width: 100%;
    max-width: 1000px;
    min-height: 600px;
    background: #fff;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
}

/* Brand Section (Left) */
.brand-section {
    flex: 1;
    background: linear-gradient(135deg, #f5f0e8 0%, #e8dfd5 100%);
    padding: 60px 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.brand-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 400px;
    height: 400px;
    background: rgba(139, 90, 43, 0.1);
    border-radius: 50%;
}

.brand-content {
    text-align: center;
    position: relative;
    z-index: 1;
}

.coffee-illustration {
    position: relative;
    margin-bottom: 40px;
}

.coffee-icon {
    font-size: 120px;
    color: #4a3428;
    display: block;
    animation: float 3s ease-in-out infinite;
}

.coffee-beans {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 180px;
}

.bean {
    position: absolute;
    font-size: 24px;
    color: #6b4423;
    animation: rotate 8s linear infinite;
}

.bean:nth-child(1) {
    top: -30px;
    left: 20px;
    animation-delay: 0s;
}

.bean:nth-child(2) {
    top: 40px;
    right: 10px;
    animation-delay: 2s;
}

.bean:nth-child(3) {
    bottom: -20px;
    left: 50%;
    animation-delay: 4s;
}

.steam {
    position: absolute;
    top: -40px;
    left: 50%;
    transform: translateX(-50%);
}

.steam span {
    display: inline-block;
    width: 3px;
    height: 30px;
    background: #8b5a2b;
    margin: 0 8px;
    border-radius: 50%;
    opacity: 0.6;
    animation: steam 2s ease-in-out infinite;
}

.steam span:nth-child(2) {
    animation-delay: 0.3s;
}

.steam span:nth-child(3) {
    animation-delay: 0.6s;
}

.brand-title {
    font-size: 42px;
    font-weight: 700;
    color: #2a2a2a;
    margin-bottom: 12px;
    letter-spacing: -1px;
}

.brand-subtitle {
    font-size: 16px;
    color: #666;
    line-height: 1.6;
}

/* Form Section (Right) */
.form-section {
    flex: 1;
    background: #2a2a2a;
    padding: 60px 50px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.form-content {
    width: 100%;
    max-width: 380px;
}

.logo-icon {
    text-align: center;
    margin-bottom: 30px;
}

.logo-icon i {
    font-size: 48px;
    color: #fff;
}

.welcome-text {
    color: #fff;
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 30px;
    line-height: 1.5;
}

.welcome-text .highlight {
    color: #b8b8b8;
    font-weight: 400;
}

.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: block;
    color: #b8b8b8;
    font-size: 13px;
    margin-bottom: 8px;
    font-weight: 500;
}

.form-input {
    width: 100%;
    padding: 14px 16px;
    background: #1a1a1a;
    border: 1px solid #3a3a3a;
    border-radius: 8px;
    color: #fff;
    font-size: 14px;
    transition: all 0.3s ease;
}

.form-input:focus {
    outline: none;
    border-color: #8b5a2b;
    background: #242424;
}

.form-input::placeholder {
    color: #666;
}

.form-input.is-invalid {
    border-color: #dc3545;
}

.error-message {
    color: #dc3545;
    font-size: 12px;
    margin-top: 6px;
}

.password-wrapper {
    position: relative;
}

.toggle-password {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #666;
    cursor: pointer;
    padding: 0;
    font-size: 16px;
    transition: color 0.3s;
}

.toggle-password:hover {
    color: #8b5a2b;
}

.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.remember-me {
    display: flex;
    align-items: center;
}

.checkbox-input {
    width: 16px;
    height: 16px;
    margin-right: 8px;
    cursor: pointer;
    accent-color: #8b5a2b;
}

.checkbox-label {
    color: #b8b8b8;
    font-size: 13px;
    cursor: pointer;
}

.forgot-link {
    color: #8b5a2b;
    font-size: 13px;
    text-decoration: none;
    transition: color 0.3s;
}

.forgot-link:hover {
    color: #a66d35;
}

.btn-signin {
    width: 100%;
    padding: 14px;
    background: #fff;
    color: #2a2a2a;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 20px;
}

.btn-signin:hover {
    background: #f0f0f0;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(255, 255, 255, 0.1);
}

.divider {
    text-align: center;
    margin: 24px 0;
    position: relative;
}

.divider::before,
.divider::after {
    content: '';
    position: absolute;
    top: 50%;
    width: 40%;
    height: 1px;
    background: #3a3a3a;
}

.divider::before {
    left: 0;
}

.divider::after {
    right: 0;
}

.divider span {
    color: #666;
    font-size: 13px;
    background: #2a2a2a;
    padding: 0 12px;
    position: relative;
}

.btn-google {
    width: 100%;
    padding: 14px;
    background: transparent;
    color: #fff;
    border: 1px solid #3a3a3a;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.btn-google:hover {
    background: #1a1a1a;
    border-color: #4a4a4a;
}

.btn-google i {
    font-size: 18px;
}

.register-link {
    text-align: center;
    margin-top: 24px;
    color: #b8b8b8;
    font-size: 14px;
}

.register-link a {
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s;
}

.register-link a:hover {
    color: #8b5a2b;
}

/* Animations */
@keyframes float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-20px);
    }
}

@keyframes rotate {
    0% {
        transform: rotate(0deg) translateX(40px) rotate(0deg);
    }
    100% {
        transform: rotate(360deg) translateX(40px) rotate(-360deg);
    }
}

@keyframes steam {
    0% {
        transform: translateY(0) scaleX(1);
        opacity: 0.6;
    }
    50% {
        transform: translateY(-15px) scaleX(1.2);
        opacity: 0.3;
    }
    100% {
        transform: translateY(-30px) scaleX(1);
        opacity: 0;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .login-wrapper {
        flex-direction: column;
        max-width: 100%;
    }

    .brand-section {
        padding: 40px 30px;
    }

    .coffee-icon {
        font-size: 80px;
    }

    .brand-title {
        font-size: 32px;
    }

    .form-section {
        padding: 40px 30px;
    }
}
</style>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('bi-eye');
        toggleIcon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('bi-eye-slash');
        toggleIcon.classList.add('bi-eye');
    }
}
</script>
@endsection