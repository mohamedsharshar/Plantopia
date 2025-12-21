<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>إنشاء حساب جديد - Plantopia</title>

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
            0% {
                transform: translateX(0) translateY(0);
            }

            100% {
                transform: translateX(-50px) translateY(-50px);
            }
        }

        /* Floating Elements */
        .floating-element {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            top: 15%;
            right: 15%;
            font-size: 2.5rem;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            top: 60%;
            left: 10%;
            font-size: 3.5rem;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            top: 25%;
            left: 75%;
            font-size: 2rem;
            animation-delay: 4s;
        }

        .floating-element:nth-child(4) {
            top: 80%;
            right: 20%;
            font-size: 3rem;
            animation-delay: 1s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            25% {
                transform: translateY(-15px) rotate(3deg);
            }

            50% {
                transform: translateY(-25px) rotate(0deg);
            }

            75% {
                transform: translateY(-15px) rotate(-3deg);
            }
        }

        /* Register Container */
        .register-container {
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
        .register-sidebar {
            background: linear-gradient(45deg, var(--plantopia-primary), var(--plantopia-secondary));
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
            min-height: 700px;
        }

        .register-sidebar::before {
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
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
            margin-bottom: 1rem;
        }

        .plantopia-subtitle {
            color: rgba(255, 255, 255, 0.95);
            font-size: 1.3rem;
            text-align: center;
            position: relative;
            z-index: 1;
            line-height: 1.7;
            max-width: 350px;
        }

        .plant-icon {
            font-size: 6rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
            animation: plantGrow 3s ease-in-out infinite;
        }

        @keyframes plantGrow {

            0%,
            100% {
                transform: scale(1) rotate(0deg);
            }

            50% {
                transform: scale(1.1) rotate(5deg);
            }
        }

        /* Right Side - Form */
        .register-form {
            padding: 3rem;
            position: relative;
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 2rem;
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
            transition: all 0.3s ease;
            background: #f8f9fa;
            position: relative;
            text-align: right;
            /* Enforce RTL */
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
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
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
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1rem;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.1);
            padding: 10px 20px;
            border-radius: 25px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .back-home a:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            transform: translateY(-2px);
        }

        /* Password Strength Indicator */
        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.875rem;
        }

        .strength-weak {
            color: #dc3545;
        }

        .strength-medium {
            color: #ffc107;
        }

        .strength-strong {
            color: var(--plantopia-primary);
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
            .register-container {
                margin: 20px;
                border-radius: 20px;
            }

            .register-sidebar {
                min-height: 300px;
                padding: 2rem;
            }

            .plant-icon {
                font-size: 4rem;
            }

            .plantopia-logo {
                font-size: 2.5rem;
            }

            .register-form {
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
    <div class="floating-element">🌳</div>

    <!-- Back to Home -->
    <div class="back-home">
        <a href="{{ route('home') }}">
            <i class="fas fa-arrow-right me-2"></i>
            العودة للرئيسية
        </a>
    </div>

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-lg-11 col-xl-10">
                <div class="register-container row g-0">
                    <!-- Left Side - Branding -->
                    <div class="col-lg-5 register-sidebar">
                        <div class="plant-icon">🌱</div>
                        <h1 class="plantopia-logo">Plantopia</h1>
                        <p class="plantopia-subtitle">
                            انضم إلى مجتمع محبي النباتات<br>
                            ابدأ رحلتك في عالم البستنة الرقمية<br>
                            واجعل حديقتك أكثر جمالاً وحيوية
                        </p>
                    </div>

                    <!-- Right Side - Register Form -->
                    <div class="col-lg-7 register-form">
                        <div class="welcome-text">
                            <h2>إنشاء حساب جديد</h2>
                            <p>انضم إلينا وابدأ رحلتك في عالم النباتات</p>
                        </div>

                        <!-- Display Errors -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Alert Container for AJAX Messages -->
                        <div id="alertContainer"></div>

                        <form method="POST" action="{{ route('register') }}" id="registerForm">
                            @csrf

                            <!-- Name Field -->
                            <div class="mb-3">
                                <div id="nameError" class="text-danger small mb-2" style="display: none;"></div>
                                <div class="input-group">
                                    <input type="text" name="name" id="name"
                                        class="form-control with-icon @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}" placeholder="الاسم الكامل" autofocus>
                                    <i class="fas fa-user input-icon"></i>
                                </div>
                            </div>

                            <!-- Email Field -->
                            <div class="mb-3">
                                <div id="emailError" class="text-danger small mb-2" style="display: none;"></div>
                                <div class="input-group">
                                    <input type="email" name="email" id="email"
                                        class="form-control with-icon @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" placeholder="البريد الإلكتروني">
                                    <i class="fas fa-envelope input-icon"></i>
                                </div>
                            </div>

                            <!-- Password Field -->
                            <div class="mb-3">
                                <div id="passwordError" class="text-danger small mb-2" style="display: none;"></div>
                                <div class="input-group">
                                    <input type="password" name="password" id="password"
                                        class="form-control with-icon @error('password') is-invalid @enderror"
                                        placeholder="كلمة المرور" style="text-align: right;">
                                    <i class="fas fa-eye input-icon password-toggle" data-target="password"></i>
                                </div>
                                <div id="passwordStrength" class="password-strength"></div>
                            </div>

                            <!-- Confirm Password Field -->
                            <div class="mb-3">
                                <div id="password_confirmationError" class="text-danger small mb-2" style="display: none;"></div>
                                <div class="input-group">
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="form-control with-icon @error('password_confirmation') is-invalid @enderror"
                                        placeholder="تأكيد كلمة المرور" style="text-align: right;">
                                    <i class="fas fa-eye input-icon password-toggle"
                                        data-target="password_confirmation"></i>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div id="termsError" class="text-danger small mb-2" style="display: none;"></div>
                                <div class="form-check">
                                    <input type="checkbox" name="terms" id="terms" class="form-check-input" value="1">
                                    <label class="form-check-label" for="terms">
                                        أوافق على
                                        <a href="{{ route('privacy-policy') }}" class="custom-link" target="_blank">
                                            شروط الاستخدام وسياسة الخصوصية
                                        </a>
                                    </label>
                                </div>
                            </div>

                            <!-- Register Button -->
                            <button type="submit" class="btn btn-primary mb-3" id="registerBtn">
                                <i class="fas fa-user-plus me-2"></i>
                                <span id="registerBtnText">إنشاء الحساب</span>
                                <div class="spinner-border spinner-border-sm me-2" role="status" id="registerSpinner" style="display: none;">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </button>
                        </form>

                        <!-- Additional Links -->
                        <div class="text-center">
                            <hr class="my-3">

                            <p class="mb-0">
                                لديك حساب بالفعل؟
                                <a href="{{ route('login') }}" class="custom-link">
                                    <i class="fas fa-sign-in-alt me-2"></i>
                                    تسجيل الدخول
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
        // Password strength checker
        document.getElementById('password').addEventListener('input', function () {
            const password = this.value;
            const strengthDiv = document.getElementById('passwordStrength');

            let strength = 0;
            let message = '';

            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;

            switch (strength) {
                case 0:
                case 1:
                case 2:
                    strengthDiv.className = 'password-strength strength-weak';
                    message = 'كلمة مرور ضعيفة';
                    break;
                case 3:
                case 4:
                    strengthDiv.className = 'password-strength strength-medium';
                    message = 'كلمة مرور متوسطة';
                    break;
                case 5:
                    strengthDiv.className = 'password-strength strength-strong';
                    message = 'كلمة مرور قوية';
                    break;
            }

            strengthDiv.textContent = password.length > 0 ? message : '';
        });

        // Confirm password validation
        document.getElementById('password_confirmation').addEventListener('input', function () {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;

            if (confirmPassword.length > 0) {
                if (password === confirmPassword) {
                    this.style.borderColor = 'var(--plantopia-primary)';
                } else {
                    this.style.borderColor = '#dc3545';
                }
            }
        });

        // Add floating animation to form elements
        document.addEventListener('DOMContentLoaded', function () {
            // Floating animation for inputs
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('focus', function () {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });

                input.addEventListener('blur', function () {
                    this.parentElement.style.transform = 'translateY(0)';
                });
            });

            // Password Toggle logic
            document.querySelectorAll('.password-toggle').forEach(icon => {
                icon.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId);

                    if (input) {
                        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                        input.setAttribute('type', type);

                        this.classList.toggle('fa-eye');
                        this.classList.toggle('fa-eye-slash');
                    }
                });
                
                // Ensure the toggle is clickable
                icon.style.pointerEvents = 'auto';
                icon.style.cursor = 'pointer';
            });

            // Real-time validation for register form
            initRegisterValidation();
        });

        function initRegisterValidation() {
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('password_confirmation');
            const termsCheckbox = document.getElementById('terms');

            // Name validation
            nameInput.addEventListener('blur', function() {
                validateName(this.value);
            });

            nameInput.addEventListener('input', function() {
                if (this.value.length > 0) {
                    clearFieldError('name');
                }
            });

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

            // Confirm password validation
            confirmPasswordInput.addEventListener('blur', function() {
                validateConfirmPassword(passwordInput.value, this.value);
            });

            confirmPasswordInput.addEventListener('input', function() {
                if (this.value.length > 0) {
                    clearFieldError('password_confirmation');
                    validateConfirmPassword(passwordInput.value, this.value);
                }
            });

            // Terms validation
            termsCheckbox.addEventListener('change', function() {
                validateTerms(this.checked);
            });
        }

        function validateName(name) {
            if (!name || name.trim().length === 0) {
                showFieldError('name', 'الاسم مطلوب');
                return false;
            }
            
            if (name.trim().length < 2) {
                showFieldError('name', 'الاسم يجب أن يحتوي على حرفين على الأقل');
                return false;
            }
            
            if (name.length > 255) {
                showFieldError('name', 'الاسم يجب ألا يزيد عن 255 حرف');
                return false;
            }
            
            clearFieldError('name');
            return true;
        }

        function validateEmail(email) {
            if (!email) {
                showFieldError('email', 'البريد الإلكتروني مطلوب');
                return false;
            }
            
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showFieldError('email', 'يجب إدخال بريد إلكتروني صحيح');
                return false;
            }
            
            if (email.length > 255) {
                showFieldError('email', 'البريد الإلكتروني يجب ألا يزيد عن 255 حرف');
                return false;
            }
            
            clearFieldError('email');
            return true;
        }

        function validatePassword(password) {
            if (!password) {
                showFieldError('password', 'كلمة المرور مطلوبة');
                return false;
            }
            
            if (password.length < 8) {
                showFieldError('password', 'كلمة المرور يجب أن تحتوي على 8 أحرف على الأقل');
                return false;
            }
            
            clearFieldError('password');
            return true;
        }

        function validateConfirmPassword(password, confirmPassword) {
            if (!confirmPassword) {
                showFieldError('password_confirmation', 'تأكيد كلمة المرور مطلوب');
                return false;
            }
            
            if (password !== confirmPassword) {
                showFieldError('password_confirmation', 'تأكيد كلمة المرور غير متطابق');
                return false;
            }
            
            clearFieldError('password_confirmation');
            return true;
        }

        function validateTerms(isChecked) {
            if (!isChecked) {
                showFieldError('terms', 'يجب الموافقة على الشروط والأحكام');
                return false;
            }
            
            clearFieldError('terms');
            return true;
        }

        function showFieldError(field, message) {
            const errorElement = document.getElementById(field + 'Error');
            const inputElement = document.getElementById(field);
            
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
            const inputElement = document.getElementById(field);
            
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