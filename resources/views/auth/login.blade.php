<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تسجيل الدخول - Plantopia</title>
    
    <!-- Bootstrap RTL CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('images/leaf.png') }}">
    
    <style>
        :root {
            --plantopia-primary: #2E8B57;
            --plantopia-secondary: #228B22;
            --plantopia-accent: #32CD32;
            --plantopia-light: #98FB98;
            --plantopia-dark: #1B5E20;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--plantopia-light) 0%, var(--plantopia-primary) 50%, var(--plantopia-dark) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="plant" patternUnits="userSpaceOnUse" width="50" height="50"><path d="M25 10C20 15 20 25 25 30C30 25 30 15 25 10M25 30C20 35 20 45 25 50C30 45 30 35 25 30" fill="rgba(255,255,255,0.03)"/></pattern></defs><rect width="100" height="100" fill="url(%23plant)"/></svg>') repeat;
            animation: backgroundMove 20s linear infinite;
        }

        @keyframes backgroundMove {
            0% { transform: translateX(0) translateY(0); }
            100% { transform: translateX(-50px) translateY(-50px); }
        }

        /* Floating Elements */
        .floating-element {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            top: 10%;
            right: 10%;
            font-size: 3rem;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            top: 70%;
            left: 15%;
            font-size: 4rem;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            top: 30%;
            left: 80%;
            font-size: 2.5rem;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-20px) rotate(5deg); }
            50% { transform: translateY(-35px) rotate(0deg); }
            75% { transform: translateY(-20px) rotate(-5deg); }
        }

        /* Login Container */
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(15px);
            overflow: hidden;
            position: relative;
            z-index: 10;
            max-width: 1200px;
            width: 100%;
        }

        /* Left Side - Branding */
        .login-sidebar {
            background: linear-gradient(45deg, var(--plantopia-primary), var(--plantopia-secondary));
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
            min-height: 600px;
        }

        .login-sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="sidebar" patternUnits="userSpaceOnUse" width="30" height="30"><path d="M15 5C12 8 12 15 15 18C18 15 18 8 15 5M15 18C12 21 12 28 15 31C18 28 18 21 15 18" fill="rgba(255,255,255,0.08)"/></pattern></defs><rect width="100" height="100" fill="url(%23sidebar)"/></svg>') repeat;
        }

        .plantopia-logo {
            color: white;
            font-size: 3.5rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            position: relative;
            z-index: 1;
            margin-bottom: 1rem;
        }

        .plantopia-subtitle {
            color: rgba(255,255,255,0.95);
            font-size: 1.3rem;
            text-align: center;
            position: relative;
            z-index: 1;
            line-height: 1.7;
            max-width: 300px;
        }

        .plant-icon {
            font-size: 6rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
            animation: plantGrow 3s ease-in-out infinite;
        }

        @keyframes plantGrow {
            0%, 100% { transform: scale(1) rotate(0deg); }
            50% { transform: scale(1.1) rotate(5deg); }
        }

        /* Right Side - Form */
        .login-form {
            padding: 3rem;
            position: relative;
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .welcome-text h2 {
            color: var(--plantopia-primary);
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
        }

        .welcome-text p {
            color: #6c757d;
            font-size: 1.1rem;
        }

        /* Form Styling */
        .form-label {
            color: var(--plantopia-primary);
            font-weight: 600;
            margin-bottom: 0.7rem;
            font-size: 1rem;
        }

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 15px 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
            position: relative;
            text-align: right; /* Enforce RTL */
        }

        /* Ensure placeholder is right aligned */
        ::placeholder {
            text-align: right;
            direction: rtl;
        }

        .form-control:focus {
            border-color: var(--plantopia-primary);
            box-shadow: 0 0 0 0.25rem rgba(46, 139, 87, 0.15);
            background: white;
            transform: translateY(-2px);
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--plantopia-primary);
            z-index: 10;
            cursor: pointer;
            pointer-events: auto;
        }

        .form-control.with-icon {
            padding-right: 50px;
        }

        /* Ensure input-group positioning */
        .input-group .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
        }

        /* Button Styling */
        .btn-primary {
            background: linear-gradient(45deg, var(--plantopia-primary), var(--plantopia-secondary));
            border: none;
            border-radius: 15px;
            padding: 15px 30px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.4s ease;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, var(--plantopia-secondary), var(--plantopia-accent));
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(46, 139, 87, 0.4);
        }

        /* Links */
        .custom-link {
            color: var(--plantopia-primary);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .custom-link:hover {
            color: var(--plantopia-secondary);
            text-decoration: underline;
        }

        /* Checkbox */
        .form-check-input:checked {
            background-color: var(--plantopia-primary);
            border-color: var(--plantopia-primary);
        }

        .form-check-label {
            color: #495057;
            font-weight: 500;
        }

        /* Alert Styling */
        .alert {
            border-radius: 15px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 1.5rem;
        }

        .alert-danger {
            background: linear-gradient(45deg, #dc3545, #c82333);
            color: white;
        }

        .alert-success {
            background: linear-gradient(45deg, var(--plantopia-accent), var(--plantopia-light));
            color: var(--plantopia-dark);
        }

        /* Field Error Styling */
        .text-danger {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.3);
            border-radius: 8px;
            padding: 8px 12px;
            font-weight: 500;
            animation: slideDown 0.3s ease;
        }

        .text-danger:before {
            content: '⚠️ ';
            margin-left: 5px;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-control.is-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15) !important;
        }

        /* Back to Home */
        .back-home {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 20;
        }

        .back-home a {
            color: rgba(255,255,255,0.9);
            font-size: 1.1rem;
            text-decoration: none;
            background: rgba(255,255,255,0.1);
            padding: 10px 20px;
            border-radius: 25px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .back-home a:hover {
            background: rgba(255,255,255,0.2);
            color: white;
            transform: translateY(-2px);
        }

        /* Password Toggle */
        .password-toggle {
            cursor: pointer !important;
            pointer-events: auto !important;
            transition: color 0.3s ease;
            z-index: 15 !important;
            position: absolute !important;
            right: 15px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
        }

        .password-toggle:hover {
            color: var(--plantopia-secondary) !important;
        }

        @media (max-width: 768px) {
            .login-container {
                margin: 20px;
                border-radius: 20px;
            }
            
            .login-sidebar {
                min-height: 300px;
                padding: 2rem;
            }
            
            .plant-icon {
                font-size: 4rem;
            }
            
            .plantopia-logo {
                font-size: 2.5rem;
            }
            
            .login-form {
                padding: 2rem;
            }
            
            .welcome-text h2 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Floating Elements -->
    <div class="floating-element">🌿</div>
    <div class="floating-element">🌱</div>
    <div class="floating-element">🍃</div>

    <!-- Back to Home -->
    <div class="back-home">
        <a href="{{ route('home') }}">
            <i class="fas fa-arrow-right me-2"></i>
            العودة للرئيسية
        </a>
    </div>

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-lg-10 col-xl-8">
                <div class="login-container row g-0">
                    <!-- Left Side - Branding -->
                    <div class="col-lg-6 login-sidebar">
                        <div class="plant-icon">🌿</div>
                        <h1 class="plantopia-logo">Plantopia</h1>
                        <p class="plantopia-subtitle">
                            عالم النباتات في متناول يدك<br>
                            نظام إدارة متكامل لحديقتك الخضراء
                        </p>
                    </div>
                    
                    <!-- Right Side - Login Form -->
                    <div class="col-lg-6 login-form">
                        <div class="welcome-text">
                            <h2>مرحباً بعودتك</h2>
                            <p>سجل دخولك للوصول إلى حديقتك الرقمية</p>
                        </div>

                        <!-- Display Errors -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                @foreach ($errors->all() as $error)
                                    {{ $error }}
                                @endforeach
                            </div>
                        @endif

                        <!-- Display Success Messages -->
                        @if (session('status'))
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('status') }}
                            </div>
                        @endif

                        <!-- Alert Container for AJAX Messages -->
                        <div id="alertContainer"></div>

                        <form method="POST" action="{{ route('login') }}" id="loginForm">
                            @csrf
                            
                            <!-- Email Field -->
                            <div class="mb-3">
                                <div id="emailError" class="text-danger small mb-2" style="display: none;"></div>
                                <div class="input-group">
                                    <input type="email" 
                                           name="email" 
                                           id="email"
                                           class="form-control with-icon @error('email') is-invalid @enderror" 
                                           value="{{ old('email') }}" 
                                           placeholder="البريد الإلكتروني"
                                           autofocus>
                                    <i class="fas fa-envelope input-icon"></i>
                                </div>
                            </div>

                            <!-- Role Selection -->
                            <div class="mb-3">
                                <div id="roleError" class="text-danger small mb-2" style="display: none;"></div>
                                <div class="input-group">
                                    <select name="role_redirect" id="role_redirect" class="form-control form-select with-icon @error('role_redirect') is-invalid @enderror">
                                        <option value="" disabled selected>تسجيل الدخول كـ...</option>
                                        <option value="user" {{ old('role_redirect') == 'user' ? 'selected' : '' }}>مستخدم (User)</option>
                                        <option value="admin" {{ old('role_redirect') == 'admin' ? 'selected' : '' }}>مدير (Admin)</option>
                                    </select>
                                    <i class="fas fa-user-tag input-icon" style="pointer-events: none;"></i>
                                </div>
                            </div>

                            <!-- Password Field -->
                            <div class="mb-3">
                                <div id="passwordError" class="text-danger small mb-2" style="display: none;"></div>
                                <div class="input-group">
                                    <input type="password" 
                                           name="password" 
                                           id="password"
                                           class="form-control with-icon @error('password') is-invalid @enderror" 
                                           placeholder="كلمة المرور">
                                    <i class="fas fa-eye input-icon password-toggle" id="togglePassword"></i>
                                </div>
                            </div>

                            <!-- Remember Me -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input type="checkbox" 
                                           name="remember" 
                                           id="remember" 
                                           class="form-check-input"
                                           {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">
                                        تذكرني لمدة أطول
                                    </label>
                                </div>
                            </div>

                            <!-- Login Button -->
                            <button type="submit" class="btn btn-primary mb-3" id="loginBtn">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                <span id="loginBtnText">تسجيل الدخول</span>
                                <div class="spinner-border spinner-border-sm me-2" role="status" id="loginSpinner" style="display: none;">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </button>
                        </form>

                        <!-- Additional Links -->
                        <div class="text-center">
                            @if (Route::has('password.request'))
                                <div class="mb-3">
                                    <a href="{{ route('password.request') }}" class="custom-link">
                                        <i class="fas fa-key me-2"></i>
                                        نسيت كلمة المرور؟
                                    </a>
                                </div>
                            @endif
                            
                            <hr class="my-3">
                            
                            <p class="mb-0">
                                ليس لديك حساب؟ 
                                <a href="{{ route('register') }}" class="custom-link">
                                    <i class="fas fa-user-plus me-2"></i>
                                    إنشاء حساب جديد
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Plantopia Auth AJAX -->
    <script src="{{ asset('js/auth-ajax.js') }}"></script>
    
    <!-- Custom JS -->
    <script>
        // Add floating animation to form elements
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.form-control');
            
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                });
            });

            // Password Toggle
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                });
                
                // Ensure the toggle is clickable
                togglePassword.style.pointerEvents = 'auto';
                togglePassword.style.cursor = 'pointer';
            }

            // Real-time validation for login form
            initLoginValidation();
        });

        function initLoginValidation() {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const roleSelect = document.getElementById('role_redirect');
            const loginForm = document.getElementById('loginForm');

            // Email validation
            emailInput.addEventListener('blur', function() {
                validateEmail(this.value);
            });

            emailInput.addEventListener('input', function() {
                if (this.value.length > 0) {
                    clearFieldError('email');
                }
            });

            // Password validation
            passwordInput.addEventListener('blur', function() {
                validatePassword(this.value);
            });

            passwordInput.addEventListener('input', function() {
                if (this.value.length > 0) {
                    clearFieldError('password');
                }
            });

            // Role validation
            roleSelect.addEventListener('change', function() {
                if (this.value) {
                    clearFieldError('role');
                }
            });

            // Form submit validation
            loginForm.addEventListener('submit', function(e) {
                let isValid = true;

                if (!validateEmail(emailInput.value)) {
                    isValid = false;
                }

                if (!validatePassword(passwordInput.value)) {
                    isValid = false;
                }

                if (!validateRole(roleSelect.value)) {
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                }
            });
        }

        function validateRole(role) {
            if (!role) {
                showFieldError('role', 'يجب اختيار نوع الحساب (مستخدم أو مدير)');
                return false;
            }
            
            clearFieldError('role');
            return true;
        }

        function validateEmail(email) {
            const emailError = document.getElementById('emailError');
            const emailInput = document.getElementById('email');
            
            if (!email) {
                showFieldError('email', 'البريد الإلكتروني مطلوب');
                return false;
            }
            
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showFieldError('email', 'يجب إدخال بريد إلكتروني صحيح');
                return false;
            }
            
            clearFieldError('email');
            return true;
        }

        function validatePassword(password) {
            const passwordError = document.getElementById('passwordError');
            const passwordInput = document.getElementById('password');
            
            if (!password) {
                showFieldError('password', 'كلمة المرور مطلوبة');
                return false;
            }
            
            if (password.length < 6) {
                showFieldError('password', 'كلمة المرور يجب أن تحتوي على 6 أحرف على الأقل');
                return false;
            }
            
            clearFieldError('password');
            return true;
        }

        function showFieldError(field, message) {
            const errorElement = document.getElementById(field + 'Error');
            const inputElement = document.getElementById(field) || document.getElementById(field + '_redirect');
            
            if (errorElement) {
                errorElement.textContent = message;
                errorElement.style.display = 'block';
            }
            
            if (inputElement) {
                inputElement.classList.add('is-invalid');
                inputElement.style.borderColor = '#dc3545';
            }
        }

        function clearFieldError(field) {
            const errorElement = document.getElementById(field + 'Error');
            const inputElement = document.getElementById(field) || document.getElementById(field + '_redirect');
            
            if (errorElement) {
                errorElement.style.display = 'none';
                errorElement.textContent = '';
            }
            
            if (inputElement) {
                inputElement.classList.remove('is-invalid');
                inputElement.style.borderColor = '';
            }
        }
    </script>
</body>
</html>
