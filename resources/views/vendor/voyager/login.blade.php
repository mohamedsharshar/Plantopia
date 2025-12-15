<!DOCTYPE html>
<html lang="{{ config('app.locale') }}" dir="{{ __('voyager::generic.is_rtl') == 'true' ? 'rtl' : 'ltr' }}">
<head>
    <title>@yield('title', 'Plantopia Admin - Login')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta name="assets-path" content="{{ route('voyager.voyager_assets') }}"/>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">

    <!-- App CSS -->
    <link rel="stylesheet" href="{{ voyager_asset('css/app.css') }}">

    <!-- Custom Plantopia Styles -->
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Open Sans', sans-serif;
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .login-sidebar {
            background: linear-gradient(45deg, #2E8B57, #228B22);
            border-radius: 15px 0 0 15px;
            position: relative;
            overflow: hidden;
        }
        
        .login-sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="plant" patternUnits="userSpaceOnUse" width="20" height="20"><path d="M10 2C8 4 8 8 10 10C12 8 12 4 10 2M10 10C8 12 8 16 10 18C12 16 12 12 10 10" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23plant)"/></svg>') repeat;
        }
        
        .plantopia-logo {
            color: white;
            font-size: 2.5rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            position: relative;
            z-index: 1;
        }
        
        .plantopia-subtitle {
            color: rgba(255,255,255,0.9);
            font-size: 1.1rem;
            position: relative;
            z-index: 1;
        }
        
        .form-group label {
            color: #2E8B57;
            font-weight: 600;
        }
        
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #2E8B57;
            box-shadow: 0 0 0 0.2rem rgba(46, 139, 87, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(45deg, #2E8B57, #228B22);
            border: none;
            border-radius: 8px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 139, 87, 0.4);
        }
        
        .plant-icon {
            font-size: 4rem;
            color: rgba(255,255,255,0.8);
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row vh-100 align-items-center justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="login-container row no-gutters">
                <!-- Left Side - Branding -->
                <div class="col-md-6 login-sidebar d-flex flex-column justify-content-center align-items-center p-5">
                    <div class="plant-icon">🌱</div>
                    <h1 class="plantopia-logo mb-3">Plantopia</h1>
                    <p class="plantopia-subtitle text-center">
                        إدارة عالم النباتات<br>
                        Your Plant Management System
                    </p>
                </div>
                
                <!-- Right Side - Login Form -->
                <div class="col-md-6 p-5">
                    <div class="text-center mb-4">
                        <h3 class="mb-2" style="color: #2E8B57;">مرحباً بك</h3>
                        <p class="text-muted">سجل دخولك للوحة التحكم</p>
                    </div>

                    <form action="{{ route('voyager.login') }}" method="POST">
                        {{ csrf_field() }}
                        
                        <div class="form-group mb-3">
                            <label for="email">البريد الإلكتروني</label>
                            <input type="email" 
                                   name="email" 
                                   id="email"
                                   placeholder="admin@plantopia.com"
                                   class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" 
                                   value="{{ old('email') }}" 
                                   required>
                            @if($errors->has('email'))
                                <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                            @endif
                        </div>

                        <div class="form-group mb-4">
                            <label for="password">كلمة المرور</label>
                            <input type="password" 
                                   name="password" 
                                   id="password"
                                   placeholder="••••••••"
                                   class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" 
                                   required>
                            @if($errors->has('password'))
                                <div class="invalid-feedback">{{ $errors->first('password') }}</div>
                            @endif
                        </div>

                        <div class="form-group mb-4">
                            <div class="form-check">
                                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                                <label class="form-check-label" for="remember">
                                    تذكرني
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">
                            دخول لوحة التحكم
                        </button>
                    </form>

                    @if($errors->any())
                        <div class="alert alert-danger mt-3">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>