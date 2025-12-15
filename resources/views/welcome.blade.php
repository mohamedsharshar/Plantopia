<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plantopia - عالم النباتات</title>
    
    <!-- Bootstrap RTL CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    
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
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        /* Navigation */
        .navbar-custom {
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(15px);
            box-shadow: 0 4px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            padding: 1rem 0;
        }
        
        .navbar-custom.scrolled {
            padding: 0.5rem 0;
            background: rgba(255,255,255,0.95);
        }
        
        .navbar-brand {
            font-weight: 700;
            color: var(--plantopia-primary) !important;
            font-size: 2rem;
            transition: all 0.3s ease;
        }
        
        .navbar-brand:before {
            content: '🌱 ';
            margin-left: 10px;
            font-size: 1.8rem;
        }
        
        .navbar-brand:hover {
            transform: scale(1.05);
        }
        
        .nav-link {
            color: var(--plantopia-dark) !important;
            font-weight: 500;
            margin: 0 10px;
            padding: 8px 16px !important;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            background: var(--plantopia-light);
            color: var(--plantopia-dark) !important;
            transform: translateY(-2px);
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--plantopia-primary) 0%, var(--plantopia-secondary) 50%, var(--plantopia-dark) 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="plant" patternUnits="userSpaceOnUse" width="40" height="40"><path d="M20 8C16 12 16 20 20 24C24 20 24 12 20 8M20 24C16 28 16 36 20 40C24 36 24 28 20 24" fill="rgba(255,255,255,0.03)"/></pattern></defs><rect width="100" height="100" fill="url(%23plant)"/></svg>') repeat;
        }
        
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to top, rgba(255,255,255,0.1), transparent);
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .plant-icon {
            font-size: 8rem;
            margin-bottom: 2rem;
            animation: float 4s ease-in-out infinite;
            text-shadow: 0 0 30px rgba(255,255,255,0.3);
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-15px) rotate(2deg); }
            50% { transform: translateY(-25px) rotate(0deg); }
            75% { transform: translateY(-15px) rotate(-2deg); }
        }
        
        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            background: linear-gradient(45deg, #fff, #e8f5e8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-subtitle {
            font-size: 1.4rem;
            margin-bottom: 3rem;
            opacity: 0.95;
            line-height: 1.8;
        }
        
        .btn-custom {
            background: rgba(255,255,255,0.15);
            border: 2px solid rgba(255,255,255,0.3);
            color: white;
            padding: 15px 35px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.4s ease;
            backdrop-filter: blur(10px);
            margin: 0 10px 10px 0;
            display: inline-block;
            text-decoration: none;
        }
        
        .btn-custom:hover {
            background: rgba(255,255,255,0.25);
            border-color: rgba(255,255,255,0.5);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .btn-custom.primary {
            background: var(--plantopia-accent);
            border-color: var(--plantopia-accent);
        }
        
        .btn-custom.primary:hover {
            background: var(--plantopia-light);
            border-color: var(--plantopia-light);
            color: var(--plantopia-dark);
        }
        
        /* Features Section */
        .features-section {
            padding: 100px 0;
            background: linear-gradient(to bottom, #f8f9fa, #ffffff);
        }
        
        .section-title {
            font-size: 3rem;
            font-weight: 700;
            color: var(--plantopia-primary);
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .section-subtitle {
            font-size: 1.2rem;
            color: #666;
            text-align: center;
            margin-bottom: 4rem;
        }
        
        .feature-card {
            background: white;
            border-radius: 25px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
            border: 1px solid rgba(46, 139, 87, 0.1);
            height: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--plantopia-primary), var(--plantopia-accent));
        }
        
        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(46, 139, 87, 0.15);
        }
        
        .feature-icon {
            font-size: 4rem;
            color: var(--plantopia-primary);
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.1);
            color: var(--plantopia-accent);
        }
        
        .feature-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--plantopia-dark);
            margin-bottom: 1rem;
        }
        
        .feature-description {
            color: #666;
            line-height: 1.7;
        }
        
        /* Stats Section */
        .stats-section {
            background: var(--plantopia-primary);
            color: white;
            padding: 80px 0;
            position: relative;
        }
        
        .stats-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="stats" patternUnits="userSpaceOnUse" width="50" height="50"><circle cx="25" cy="25" r="2" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23stats)"/></svg>') repeat;
        }
        
        .stat-item {
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        .stat-number {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--plantopia-light);
        }
        
        .stat-label {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        /* Footer */
        .footer {
            background: var(--plantopia-dark);
            color: white;
            padding: 60px 0 30px;
        }
        
        .footer h5 {
            color: var(--plantopia-light);
            margin-bottom: 1.5rem;
            font-weight: 600;
        }
        
        .footer a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer a:hover {
            color: var(--plantopia-light);
        }
        
        .social-links a {
            display: inline-block;
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 45px;
            margin: 0 5px;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background: var(--plantopia-accent);
            transform: translateY(-3px);
        }
        
        /* Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease forwards;
        }
        
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .plant-icon {
                font-size: 5rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .feature-card {
                margin-bottom: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Plantopia</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">المميزات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">من نحن</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">اتصل بنا</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    @auth
                        @if(auth()->user()->hasRole('admin'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-1"></i>
                                    لوحة التحكم
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('dashboard') }}">
                                    <i class="fas fa-user me-1"></i>
                                    حسابي
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link">
                                    <i class="fas fa-sign-out-alt me-1"></i>
                                    تسجيل الخروج
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>
                                تسجيل الدخول
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-1"></i>
                                إنشاء حساب
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <div class="hero-content fade-in">
                        <div class="plant-icon">🌿</div>
                        <h1 class="hero-title">مرحباً بك في Plantopia</h1>
                        <p class="hero-subtitle">
                            عالم النباتات في متناول يدك - نظام متكامل لإدارة ومراقبة النباتات
                            مع تقنيات حديثة وواجهة سهلة الاستخدام لجعل حديقتك أكثر جمالاً وحيوية
                        </p>
                        <div class="d-flex gap-3 flex-wrap">
                            @auth
                                <div class="alert alert-success d-inline-block mb-3">
                                    <i class="fas fa-user-check me-2"></i>
                                    مرحباً {{ auth()->user()->name }}! 
                                </div>
                                <br>
                                @if(auth()->user()->hasRole('admin'))
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-custom primary">
                                        <i class="fas fa-tachometer-alt me-2"></i>
                                        لوحة التحكم
                                    </a>
                                @endif
                                <a href="{{ route('dashboard') }}" class="btn btn-custom">
                                    <i class="fas fa-leaf me-2"></i>
                                    حديقتي
                                </a>
                                <a href="/live-data" class="btn btn-custom">
                                    <i class="fas fa-chart-line me-2"></i>
                                    البيانات المباشرة
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-custom primary">
                                    <i class="fas fa-sign-in-alt me-2"></i>
                                    تسجيل الدخول
                                </a>
                                <a href="{{ route('register') }}" class="btn btn-custom">
                                    <i class="fas fa-user-plus me-2"></i>
                                    إنشاء حساب جديد
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div style="font-size: 20rem; opacity: 0.2; animation: float 6s ease-in-out infinite;">🌱</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features-section">
        <div class="container">
            <div class="fade-in">
                <h2 class="section-title">مميزات Plantopia</h2>
                <p class="section-subtitle">نظام شامل لإدارة النباتات بأحدث التقنيات والحلول المبتكرة</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <h4 class="feature-title">إدارة النباتات الذكية</h4>
                        <p class="feature-description">
                            نظام متكامل لتتبع ومراقبة نمو النباتات مع قاعدة بيانات شاملة وتذكيرات ذكية للري والعناية
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4 class="feature-title">تحليل البيانات المتقدم</h4>
                        <p class="feature-description">
                            رسوم بيانية تفاعلية وإحصائيات مفصلة لمراقبة صحة النباتات ونموها مع تقارير دورية
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4 class="feature-title">مراقبة مباشرة</h4>
                        <p class="feature-description">
                            متابعة حالة النباتات في الوقت الفعلي مع أجهزة استشعار للحرارة والرطوبة والإضاءة
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4 class="feature-title">إدارة المستخدمين</h4>
                        <p class="feature-description">
                            نظام أدوار وصلاحيات متقدم لإدارة فريق العمل بكفاءة مع تحكم كامل في الوصول
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <h4 class="feature-title">تنبيهات ذكية</h4>
                        <p class="feature-description">
                            إشعارات تلقائية لمواعيد الري والتسميد والعناية بالنباتات مع تخصيص كامل للتذكيرات
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card fade-in">
                        <div class="feature-icon">
                            <i class="fas fa-cloud"></i>
                        </div>
                        <h4 class="feature-title">التخزين السحابي</h4>
                        <p class="feature-description">
                            حفظ آمن لجميع بياناتك في السحابة مع إمكانية الوصول من أي مكان وفي أي وقت
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item fade-in">
                        <div class="stat-number">1000+</div>
                        <div class="stat-label">نبتة مراقبة</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item fade-in">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">مستخدم نشط</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item fade-in">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">مراقبة مستمرة</div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-item fade-in">
                        <div class="stat-number">99%</div>
                        <div class="stat-label">رضا العملاء</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5>🌱 Plantopia</h5>
                    <p class="mb-3">نظام إدارة النباتات المتكامل - نجعل حديقتك أكثر جمالاً وحيوية مع أحدث التقنيات.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>روابط سريعة</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}">الرئيسية</a></li>
                        <li class="mb-2"><a href="{{ route('about') }}">من نحن</a></li>
                        <li class="mb-2"><a href="{{ route('contact') }}">اتصل بنا</a></li>
                        <li class="mb-2"><a href="/live-data">البيانات المباشرة</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>الخدمات</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#">مراقبة النباتات</a></li>
                        <li class="mb-2"><a href="#">تحليل البيانات</a></li>
                        <li class="mb-2"><a href="#">التنبيهات الذكية</a></li>
                        <li class="mb-2"><a href="#">الاستشارات</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>تواصل معنا</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@plantopia.com</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> +20 100 383 1471</li>
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> القاهرة، مصر</li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; {{ date('Y') }} Plantopia. جميع الحقوق محفوظة.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="{{ route('privacy-policy') }}" class="me-3">سياسة الخصوصية</a>
                    <a href="#">شروط الاستخدام</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-custom');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Fade in animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationDelay = '0.2s';
                    entry.target.style.animationFillMode = 'forwards';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>