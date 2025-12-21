<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plantopia - عالم النباتات</title>
    <link rel="icon" href="{{ asset('images/leaf.png') }}">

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
        /* Navigation */
        .navbar {
            background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary));
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-family: 'Cairo', sans-serif;
            font-size: 2rem;
            color: white !important;
            font-weight: 700;
        }

        .navbar-brand:before {
            content: '🌱 ';
            margin-left: 10px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            font-size: 1.1rem;
            margin: 0 10px;
            padding: 8px 16px !important;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white !important;
            transform: translateY(-2px);
        }

        .dropdown-menu {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: none;
            border-radius: 15px;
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
            background: linear-gradient(to top, rgba(255, 255, 255, 0.1), transparent);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .plant-icon {
            font-size: 8rem;
            margin-bottom: 2rem;
            animation: float 4s ease-in-out infinite;
            text-shadow: 0 0 30px rgba(255, 255, 255, 0.3);
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            25% {
                transform: translateY(-15px) rotate(2deg);
            }

            50% {
                transform: translateY(-25px) rotate(0deg);
            }

            75% {
                transform: translateY(-15px) rotate(-2deg);
            }
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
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
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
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
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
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
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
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
            color: rgba(255, 255, 255, 0.8);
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
            background: rgba(255, 255, 255, 0.1);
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

        /* How It Works Section */
        .how-it-works {
            background: #fff;
        }

        .step-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            position: relative;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .step-card:hover {
            border-color: var(--plantopia-primary);
            transform: translateY(-10px);
        }

        .step-number {
            position: absolute;
            top: -20px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-accent));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(46, 139, 87, 0.4);
        }

        .step-icon {
            font-size: 3rem;
            color: var(--plantopia-primary);
            margin-bottom: 1.5rem;
        }

        .step-card h4 {
            color: var(--plantopia-dark);
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .step-card p {
            color: #666;
            margin-bottom: 0;
        }

        /* Testimonials Section */
        .testimonials-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }

        .testimonial-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            height: 100%;
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(46, 139, 87, 0.15);
        }

        .testimonial-stars {
            color: #ffc107;
            margin-bottom: 1rem;
        }

        .testimonial-text {
            color: #555;
            font-style: italic;
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-accent));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .author-info h6 {
            margin-bottom: 0;
            color: var(--plantopia-dark);
            font-weight: 600;
        }

        .author-info span {
            color: #888;
            font-size: 0.9rem;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--plantopia-dark) 0%, var(--plantopia-primary) 50%, var(--plantopia-secondary) 100%);
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="cta" patternUnits="userSpaceOnUse" width="30" height="30"><circle cx="15" cy="15" r="1.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23cta)"/></svg>') repeat;
        }

        .cta-content {
            position: relative;
            z-index: 1;
            color: white;
        }

        .cta-content h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .cta-content p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        .cta-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Newsletter Section */
        .newsletter-section {
            background: #fff;
        }

        .newsletter-card {
            background: linear-gradient(135deg, var(--plantopia-light) 0%, #e8f5e9 100%);
            border-radius: 25px;
            padding: 3rem;
            box-shadow: 0 15px 35px rgba(46, 139, 87, 0.15);
        }

        .newsletter-card h3 {
            color: var(--plantopia-dark);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .newsletter-card p {
            color: #555;
        }

        .newsletter-form .form-control {
            border-radius: 50px 0 0 50px;
            padding: 15px 25px;
            border: 2px solid var(--plantopia-primary);
            border-right: none;
        }

        .newsletter-form .form-control:focus {
            box-shadow: none;
            border-color: var(--plantopia-accent);
        }

        .newsletter-form .btn {
            border-radius: 0 50px 50px 0;
            padding: 15px 30px;
            background: var(--plantopia-primary);
            border: 2px solid var(--plantopia-primary);
        }

        .newsletter-form .btn:hover {
            background: var(--plantopia-dark);
            border-color: var(--plantopia-dark);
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

            .cta-content h2 {
                font-size: 1.8rem;
            }

            .newsletter-card {
                padding: 2rem;
            }

            .newsletter-form .form-control {
                border-radius: 50px;
                border: 2px solid var(--plantopia-primary);
                margin-bottom: 10px;
            }

            .newsletter-form .btn {
                border-radius: 50px;
                width: 100%;
            }

            .newsletter-form .input-group {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    @include('partials.public-navbar')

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
                                @if(auth()->user()->hasRole('admin'))
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-custom primary">
                                        <i class="fas fa-tachometer-alt me-2"></i>
                                        لوحة التحكم
                                    </a>
                                @endif
                                <a href="{{ route('garden') }}" class="btn btn-custom">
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

    <!-- How It Works Section -->
    <section class="how-it-works py-5">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 class="section-title">كيف يعمل Plantopia؟</h2>
                <p class="section-subtitle">ثلاث خطوات بسيطة للبدء في رحلتك مع النباتات</p>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="step-card fade-in">
                        <div class="step-number">1</div>
                        <div class="step-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h4>أنشئ حسابك</h4>
                        <p>سجل مجاناً وأنشئ ملفك الشخصي في دقائق معدودة</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="step-card fade-in">
                        <div class="step-number">2</div>
                        <div class="step-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h4>أضف نباتاتك</h4>
                        <p>أضف نباتاتك وحدد متطلبات العناية لكل نبتة</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="step-card fade-in">
                        <div class="step-number">3</div>
                        <div class="step-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>راقب وتابع</h4>
                        <p>تابع نمو نباتاتك واحصل على تنبيهات ذكية</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section py-5">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 class="section-title">ماذا يقول عملاؤنا؟</h2>
                <p class="section-subtitle">آراء حقيقية من مستخدمين سعداء</p>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card fade-in">
                        <div class="testimonial-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">"Plantopia غير طريقة اهتمامي بنباتاتي تماماً! التنبيهات الذكية ساعدتني كثيراً في الحفاظ على صحة نباتاتي."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="author-info">
                                <h6>أحمد محمد</h6>
                                <span>مزارع هاوي</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card fade-in">
                        <div class="testimonial-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">"واجهة سهلة الاستخدام وتقارير مفصلة. أنصح به بشدة لكل من يحب النباتات ويريد الاهتمام بها بشكل احترافي."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="author-info">
                                <h6>سارة أحمد</h6>
                                <span>مصممة حدائق</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card fade-in">
                        <div class="testimonial-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="testimonial-text">"البيانات المباشرة ممتازة! أستطيع مراقبة درجة الحرارة والرطوبة في أي وقت. خدمة عملاء رائعة أيضاً."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="author-info">
                                <h6>محمود علي</h6>
                                <span>صاحب مشتل</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content text-center fade-in">
                <h2>ابدأ رحلتك مع Plantopia اليوم!</h2>
                <p>انضم لآلاف المستخدمين الذين يثقون بنا في العناية بنباتاتهم</p>
                <div class="cta-buttons">
                    @guest
                    <a href="{{ route('register') }}" class="btn btn-custom primary btn-lg">
                        <i class="fas fa-rocket me-2"></i>
                        ابدأ مجاناً
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-custom btn-lg">
                        <i class="fas fa-envelope me-2"></i>
                        تواصل معنا
                    </a>
                    @else
                    <a href="{{ route('garden') }}" class="btn btn-custom primary btn-lg">
                        <i class="fas fa-leaf me-2"></i>
                        اذهب لحديقتي
                    </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="newsletter-card fade-in">
                        <div class="row align-items-center">
                            <div class="col-lg-6 mb-4 mb-lg-0">
                                <h3><i class="fas fa-envelope-open-text me-2"></i>اشترك في نشرتنا البريدية</h3>
                                <p class="mb-0">احصل على نصائح أسبوعية للعناية بنباتاتك وآخر الأخبار</p>
                            </div>
                            <div class="col-lg-6">
                                @if(session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif
                                @if(session('error'))
                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                @endif
                                <form action="{{ route('subscribe') }}" method="POST" class="newsletter-form" id="subscribeForm">
                                    @csrf
                                    <div class="input-group">
                                        <input type="email" name="email" class="form-control" placeholder="بريدك الإلكتروني" required>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                    </div>
                                    <div id="subscribeMessage" class="mt-2"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
    document.getElementById('subscribeForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = this;
        const formData = new FormData(form);
        const msgDiv = document.getElementById('subscribeMessage');
        
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            
            if (data.success) {
                msgDiv.innerHTML = '<div class="alert alert-success py-2">' + data.message + '</div>';
                form.reset();
            } else {
                msgDiv.innerHTML = '<div class="alert alert-danger py-2">' + data.message + '</div>';
            }
        } catch (e) {
            msgDiv.innerHTML = '<div class="alert alert-danger py-2">حدث خطأ، حاول مرة أخرى</div>';
        }
    });
    </script>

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
        window.addEventListener('scroll', function () {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(46, 139, 87, 0.95)';
            } else {
                navbar.style.background = 'linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary))';
            }
        });

        // Fade in animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function (entries) {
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