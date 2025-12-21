<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Plantopia Admin - تسجيل الدخول</title>
    <link rel="icon" href="{{ asset('images/leaf.png') }}">
    
    <!-- Bootstrap RTL CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --plantopia-primary: #2E8B57;
            --plantopia-secondary: #228B22;
            --plantopia-accent: #32CD32;
        }
        
        body {
            background: linear-gradient(135deg, var(--plantopia-light) 0%, var(--plantopia-primary) 50%, var(--plantopia-dark) 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            overflow: hidden;
        }
        
        .login-sidebar {
            background: linear-gradient(45deg, var(--plantopia-primary), var(--plantopia-secondary));
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
        }
        
        .login-sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="plant" patternUnits="userSpaceOnUse" width="25" height="25"><path d="M12.5 3C10 6 10 12 12.5 15C15 12 15 6 12.5 3M12.5 15C10 18 10 24 12.5 27C15 24 15 18 12.5 15" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23plant)"/></svg>') repeat;
        }
        
        .plantopia-logo {
            color: white;
            font-size: 3rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            position: relative;
            z-index: 1;
            margin-bottom: 1rem;
        }
        
        .plantopia-subtitle {
            color: rgba(255,255,255,0.9);
            font-size: 1.2rem;
            text-align: center;
            position: relative;
            z-index: 1;
            line-height: 1.6;
        }
        
        .plant-icon {
            font-size: 5rem;
            color: rgba(255,255,255,0.8);
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }
        
        .login-form {
            padding: 3rem;
        }
        
        .form-label {
            color: var(--plantopia-primary);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 15px 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .form-control:focus {
            border-color: var(--plantopia-primary);
            box-shadow: 0 0 0 0.25rem rgba(46, 139, 87, 0.25);
            background: white;
        }
        
        .btn-primary {
            background: linear-gradient(45deg, var(--plantopia-primary), var(--plantopia-secondary));
            border: none;
            border-radius: 12px;
            padding: 15px 30px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(46, 139, 87, 0.4);
        }
        
        .form-check-input:checked {
            background-color: var(--plantopia-primary);
            border-color: var(--plantopia-primary);
        }
        
        .alert {
            border-radius: 12px;
            border: none;
        }
        
        .welcome-text {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .welcome-text h2 {
            color: var(--plantopia-primary);
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .welcome-text p {
            color: #6c757d;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <div class="login-container row g-0">
                    <!-- Left Side - Branding -->
                    <div class="col-lg-6 login-sidebar">
                        <div class="plant-icon">🌿</div>
                        <h1 class="plantopia-logo">Plantopia</h1>
                        <p class="plantopia-subtitle">
                            لوحة تحكم إدارة النباتات<br>
                            نظام إدارة متكامل لعالم النباتات
                        </p>
                    </div>
                    
                    <!-- Right Side - Login Form -->
                    <div class="col-lg-6 login-form">
                        <div class="welcome-text">
                            <h2>مرحباً بك مرة أخرى</h2>
                            <p>سجل دخولك للوصول إلى لوحة التحكم</p>
                        </div>

                        @if(session('error'))
                            <div class="alert alert-danger mb-4">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                {{ session('error') }}
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="alert alert-success mb-4">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                            </div>
                        @endif

                        <form action="{{ route('admin.authenticate') }}" method="POST">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-2"></i>
                                    البريد الإلكتروني
                                </label>
                                <input type="email" 
                                       name="email" 
                                       id="email"
                                       class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}" 
                                       placeholder="admin@plantopia.com"
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>
                                    كلمة المرور
                                </label>
                                <input type="password" 
                                       name="password" 
                                       id="password"
                                       class="form-control @error('password') is-invalid @enderror" 
                                       placeholder="••••••••"
                                       required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <div class="form-check">
                                    <input type="checkbox" name="remember" id="remember" class="form-check-input">
                                    <label class="form-check-label" for="remember">
                                        تذكرني لمدة أطول
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                دخول لوحة التحكم
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <a href="{{ url('/') }}" class="text-muted text-decoration-none">
                                <i class="fas fa-arrow-right me-2"></i>
                                العودة للموقع الرئيسي
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>