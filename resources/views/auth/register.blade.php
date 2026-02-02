@extends('layouts.app')

@section('content')
<div class="register-container">
    <div class="register-card">
        <div class="register-header">
            <h2>{{ __('Create Account') }}</h2>
            <p class="register-subtitle">Join our community today</p>
        </div>

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="register-form">
            @csrf

            <!-- Profile Image Preview -->
            <div class="profile-image-section">
                <div class="image-preview-container">
                    <div class="image-preview" id="imagePreview">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="image-upload-btn">
                        <label for="profile_image" class="upload-label">
                            <i class="fas fa-camera"></i>
                            <span>Upload Photo</span>
                        </label>
                        <input id="profile_image" type="file" 
                               class="file-input @error('profile_image') is-invalid @enderror" 
                               name="profile_image" accept="image/*"
                               onchange="previewImage(event)">
                    </div>
                </div>
                @error('profile_image')
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>

            <!-- Name Field -->
            <div class="form-group">
                <label for="name" class="form-label">
                    <i class="fas fa-user"></i> {{ __('Full Name') }}
                </label>
                <div class="input-with-icon">
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                           name="name" value="{{ old('name') }}" 
                           required autocomplete="name" autofocus
                           placeholder="Enter your full name">
                </div>
                @error('name')
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>

            <!-- Email Field -->
            <div class="form-group">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope"></i> {{ __('Email Address') }}
                </label>
                <div class="input-with-icon">
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email') }}" 
                           required autocomplete="email"
                           placeholder="Enter your email">
                </div>
                @error('email')
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="form-group">
                <label for="password" class="form-label">
                    <i class="fas fa-lock"></i> {{ __('Password') }}
                </label>
                <div class="input-with-icon">
                    <input id="password" type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           name="password" required autocomplete="new-password"
                           placeholder="Create a password">
                    <span class="password-toggle" onclick="togglePassword('password')">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
                @error('password')
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
                
                <!-- Password Requirements -->
                <div class="password-requirements">
                    <p class="requirements-title">Password must contain:</p>
                    <ul>
                        <li class="req-char" id="req-length">At least 8 characters</li>
                        <li class="req-char" id="req-uppercase">One uppercase letter</li>
                        <li class="req-char" id="req-lowercase">One lowercase letter</li>
                        <li class="req-char" id="req-number">One number</li>
                    </ul>
                </div>
            </div>

            <!-- Confirm Password Field -->
            <div class="form-group">
                <label for="password-confirm" class="form-label">
                    <i class="fas fa-lock"></i> {{ __('Confirm Password') }}
                </label>
                <div class="input-with-icon">
                    <input id="password-confirm" type="password" 
                           class="form-control" name="password_confirmation" 
                           required autocomplete="new-password"
                           placeholder="Confirm your password">
                    <span class="password-toggle" onclick="togglePassword('password-confirm')">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
                <div id="password-match" class="match-status"></div>
            </div>

            <!-- Terms & Conditions -->
            <div class="form-group terms-group">
                <div class="checkbox-wrapper">
                    <input type="checkbox" name="terms" id="terms" required>
                    <label for="terms" class="terms-label">
                        I agree to the <a href="#" class="terms-link">Terms & Conditions</a> 
                        and <a href="#" class="terms-link">Privacy Policy</a>
                    </label>
                </div>
                @error('terms')
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="form-group">
                <button type="submit" class="register-btn" id="registerBtn">
                    <span class="btn-text">{{ __('Create Account') }}</span>
                    <i class="fas fa-user-plus"></i>
                </button>
            </div>

            <!-- Divider -->
            <div class="divider">
                <span>or sign up with</span>
            </div>

            <!-- Social Signup -->
            <div class="social-signup">
                <button type="button" class="social-btn google-btn">
                    <i class="fab fa-google"></i> Google
                </button>
                <button type="button" class="social-btn facebook-btn">
                    <i class="fab fa-facebook-f"></i> Facebook
                </button>
            </div>

            <!-- Login Link -->
            <div class="login-link">
                <p>Already have an account? 
                    <a href="{{ route('login') }}" class="login-text">
                        {{ __('Sign In') }}
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>

<style>
/* Main Container */
.register-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 20px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Card Styling */
.register-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    width: 100%;
    max-width: 500px;
    overflow: hidden;
    transition: transform 0.3s ease;
}

.register-card:hover {
    transform: translateY(-5px);
}

/* Header */
.register-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 40px 30px;
    text-align: center;
}

.register-header h2 {
    margin: 0;
    font-size: 28px;
    font-weight: 600;
}

.register-subtitle {
    margin: 8px 0 0;
    opacity: 0.9;
    font-size: 14px;
}

/* Form */
.register-form {
    padding: 30px;
}

/* Profile Image Section */
.profile-image-section {
    text-align: center;
    margin-bottom: 30px;
}

.image-preview-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
}

.image-preview {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 60px;
    overflow: hidden;
    border: 5px solid white;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.upload-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: #667eea;
    color: white;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 14px;
}

.upload-label:hover {
    background: #764ba2;
    transform: translateY(-2px);
}

.file-input {
    display: none;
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

.input-with-icon i:first-child {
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

/* Password Requirements */
.password-requirements {
    background: #f8fafc;
    border-radius: 10px;
    padding: 15px;
    margin-top: 10px;
    border-left: 4px solid #667eea;
}

.requirements-title {
    margin: 0 0 10px 0;
    color: #4a5568;
    font-size: 13px;
    font-weight: 600;
}

.password-requirements ul {
    margin: 0;
    padding-left: 20px;
    list-style: none;
}

.password-requirements li {
    margin-bottom: 5px;
    color: #a0aec0;
    font-size: 12px;
    position: relative;
}

.password-requirements li:before {
    content: "✗";
    position: absolute;
    left: -20px;
}

.password-requirements li.valid {
    color: #38a169;
}

.password-requirements li.valid:before {
    content: "✓";
}

/* Password Match Status */
.match-status {
    margin-top: 5px;
    font-size: 13px;
    padding: 5px 10px;
    border-radius: 6px;
    display: none;
}

.match-status.matching {
    display: block;
    color: #38a169;
    background: #f0fff4;
    border-left: 3px solid #38a169;
}

.match-status.not-matching {
    display: block;
    color: #e53e3e;
    background: #fff5f5;
    border-left: 3px solid #e53e3e;
}

/* Terms & Conditions */
.terms-group {
    background: #f8fafc;
    padding: 15px;
    border-radius: 12px;
    margin: 25px 0;
}

.checkbox-wrapper {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.checkbox-wrapper input[type="checkbox"] {
    margin-top: 4px;
    width: 18px;
    height: 18px;
    accent-color: #667eea;
    cursor: pointer;
}

.terms-label {
    color: #4a5568;
    font-size: 14px;
    line-height: 1.5;
    cursor: pointer;
}

.terms-link {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
}

.terms-link:hover {
    text-decoration: underline;
}

/* Register Button */
.register-btn {
    width: 100%;
    padding: 18px;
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

.register-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
}

.register-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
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

/* Social Signup */
.social-signup {
    display: flex;
    gap: 15px;
    margin-bottom: 30px;
}

.social-btn {
    flex: 1;
    padding: 14px;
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

.facebook-btn:hover {
    background: #f8fafc;
    border-color: #1877f2;
    color: #1877f2;
}

/* Login Link */
.login-link {
    text-align: center;
    color: #718096;
    font-size: 15px;
    padding-top: 20px;
    border-top: 1px solid #e2e8f0;
}

.login-text {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: color 0.3s;
}

.login-text:hover {
    color: #764ba2;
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

/* Responsive Design */
@media (max-width: 480px) {
    .register-card {
        max-width: 100%;
        margin: 0 15px;
    }
    
    .register-header,
    .register-form {
        padding: 25px 20px;
    }
    
    .social-signup {
        flex-direction: column;
    }
    
    .image-preview {
        width: 100px;
        height: 100px;
        font-size: 50px;
    }
}
</style>

<script>
// Image Preview
function previewImage(event) {
    const preview = document.getElementById('imagePreview');
    const file = event.target.files[0];
    const reader = new FileReader();
    
    reader.onload = function(e) {
        preview.innerHTML = `<img src="${e.target.result}" alt="Profile Preview">`;
    }
    
    if (file) {
        reader.readAsDataURL(file);
    }
}

// Password Toggle
function togglePassword(fieldId) {
    const input = document.getElementById(fieldId);
    const toggleIcon = input.nextElementSibling.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}

// Password Validation
const passwordInput = document.getElementById('password');
const confirmPasswordInput = document.getElementById('password-confirm');
const matchStatus = document.getElementById('password-match');
const requirements = {
    length: document.getElementById('req-length'),
    uppercase: document.getElementById('req-uppercase'),
    lowercase: document.getElementById('req-lowercase'),
    number: document.getElementById('req-number')
};

function validatePassword(password) {
    // Length validation
    requirements.length.classList.toggle('valid', password.length >= 8);
    
    // Uppercase validation
    requirements.uppercase.classList.toggle('valid', /[A-Z]/.test(password));
    
    // Lowercase validation
    requirements.lowercase.classList.toggle('valid', /[a-z]/.test(password));
    
    // Number validation
    requirements.number.classList.toggle('valid', /\d/.test(password));
    
    return password.length >= 8 && 
           /[A-Z]/.test(password) && 
           /[a-z]/.test(password) && 
           /\d/.test(password);
}

function checkPasswordMatch() {
    const password = passwordInput.value;
    const confirmPassword = confirmPasswordInput.value;
    
    if (!password || !confirmPassword) {
        matchStatus.className = 'match-status';
        return;
    }
    
    if (password === confirmPassword) {
        matchStatus.className = 'match-status matching';
        matchStatus.innerHTML = '<i class="fas fa-check-circle"></i> Passwords match';
    } else {
        matchStatus.className = 'match-status not-matching';
        matchStatus.innerHTML = '<i class="fas fa-times-circle"></i> Passwords do not match';
    }
}

// Real-time password validation
passwordInput.addEventListener('input', function() {
    validatePassword(this.value);
    checkPasswordMatch();
    
    // Enable/disable register button based on password strength
    const registerBtn = document.getElementById('registerBtn');
    if (validatePassword(this.value)) {
        registerBtn.disabled = false;
    } else {
        registerBtn.disabled = true;
    }
});

confirmPasswordInput.addEventListener('input', checkPasswordMatch);

// Form validation on submit
document.querySelector('.register-form').addEventListener('submit', function(e) {
    const password = passwordInput.value;
    const confirmPassword = confirmPasswordInput.value;
    const termsChecked = document.getElementById('terms').checked;
    
    if (!validatePassword(password)) {
        e.preventDefault();
        alert('Please ensure your password meets all requirements.');
        return;
    }
    
    if (password !== confirmPassword) {
        e.preventDefault();
        alert('Passwords do not match.');
        return;
    }
    
    if (!termsChecked) {
        e.preventDefault();
        alert('Please agree to the Terms & Conditions and Privacy Policy.');
        return;
    }
});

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

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        alert("{{ session('success') }}");
    }, 500);
});
</script>
@endif
@endsection