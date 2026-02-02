@extends('layouts.app')

@section('content')
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h2>{{ __('Welcome Back') }}</h2>
            <p class="login-subtitle">Sign in to your account</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="login-form">
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope"></i> {{ __('Email Address') }}
                </label>
                <div class="input-with-icon">
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                        name="email" value="{{ old('email') }}"
                        required autocomplete="email" autofocus
                        placeholder="Enter your email">
                </div>
                @error('email')
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group">
                <div class="form-label-row">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock"></i> {{ __('Password') }}
                    </label>
                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">
                        {{ __('Forgot Password?') }}
                    </a>
                    @endif
                </div>
                <div class="input-with-icon">
                    <input id="password" type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        name="password" required autocomplete="current-password"
                        placeholder="Enter your password">
                    <span class="password-toggle" onclick="togglePassword()">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
                @error('password')
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>

            <div class="form-group remember-row">
                <div class="checkbox-wrapper">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember" class="remember-label">
                        {{ __('Remember Me') }}
                    </label>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="login-btn">
                    <span class="btn-text">{{ __('Sign In') }}</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>

            <div class="divider">
                <span>or continue with</span>
            </div>

            <div class="social-login">
                <button type="button" class="social-btn google-btn">
                    <i class="fab fa-google"></i> Google
                </button>
                <button type="button" class="social-btn github-btn">
                    <i class="fab fa-github"></i> GitHub
                </button>
            </div>

            <div class="register-link">
                <p>Don't have an account?
                    <a href="{{ route('register') }}" class="register-text">
                        {{ __('Create Account') }}
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>

<style>
    /* Main Container */
    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 20px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Card Styling */
    .login-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        width: 100%;
        max-width: 450px;
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .login-card:hover {
        transform: translateY(-5px);
    }

    /* Header */
    .login-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 40px 30px;
        text-align: center;
    }

    .login-header h2 {
        margin: 0;
        font-size: 28px;
        font-weight: 600;
    }

    .login-subtitle {
        margin: 8px 0 0;
        opacity: 0.9;
        font-size: 14px;
    }

    /* Form */
    .login-form {
        padding: 40px 30px;
    }

    /* Form Groups */
    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #4a5568;
        font-weight: 500;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-label i {
        color: #667eea;
        width: 20px;
    }

    .form-label-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    /* Input Fields */
    .input-with-icon {
        position: relative;
    }

    .form-control {
        width: 100%;
        padding: 15px 20px;
        padding-left: 45px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #f8fafc;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .input-with-icon i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #a0aec0;
    }

    .password-toggle {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #a0aec0;
        transition: color 0.3s;
    }

    .password-toggle:hover {
        color: #667eea;
    }

    /* Error Messages */
    .error-message {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #e53e3e;
        font-size: 13px;
        margin-top: 5px;
        padding: 8px 12px;
        background: #fff5f5;
        border-radius: 6px;
        border-left: 3px solid #e53e3e;
    }

    /* Remember Me */
    .remember-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .remember-label {
        color: #4a5568;
        cursor: pointer;
        font-size: 14px;
    }

    input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #667eea;
        cursor: pointer;
    }

    .forgot-link {
        color: #667eea;
        text-decoration: none;
        font-size: 14px;
        transition: color 0.3s;
    }

    .forgot-link:hover {
        color: #764ba2;
        text-decoration: underline;
    }

    /* Login Button */
    .login-btn {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s ease;
    }

    .login-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }

    .login-btn:active {
        transform: translateY(0);
    }

    /* Divider */
    .divider {
        display: flex;
        align-items: center;
        margin: 30px 0;
        color: #a0aec0;
        font-size: 14px;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #e2e8f0;
    }

    .divider span {
        padding: 0 15px;
    }

    /* Social Login */
    .social-login {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
    }

    .social-btn {
        flex: 1;
        padding: 12px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .google-btn:hover {
        background: #f8fafc;
        border-color: #dd4b39;
        color: #dd4b39;
    }

    .github-btn:hover {
        background: #f8fafc;
        border-color: #333;
        color: #333;
    }

    /* Register Link */
    .register-link {
        text-align: center;
        color: #718096;
        font-size: 15px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .register-text {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: color 0.3s;
    }

    .register-text:hover {
        color: #764ba2;
    }

    /* Responsive Design */
    @media (max-width: 480px) {
        .login-card {
            max-width: 100%;
            margin: 0 15px;
        }

        .login-header,
        .login-form {
            padding: 30px 20px;
        }

        .social-login {
            flex-direction: column;
        }
    }
</style>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.querySelector('.password-toggle i');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }

    // Add focus effects
    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });

        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });
</script>

@if(session('status'))
<script>
    // Show success message if redirected from registration
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(() => {
            alert("{{ session('status') }}");
        }, 500);
    });
</script>
@endif
@endsection