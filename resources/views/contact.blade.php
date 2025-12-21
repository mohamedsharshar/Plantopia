<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اتصل بنا - Plantopia</title>
    <link rel="icon" href="{{ asset('images/leaf.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            line-height: 1.6;
        }

        /* Navigation */
        .navbar-custom {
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

        .nav-link:hover,
        .nav-link.active {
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
        .hero-contact {
            background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary));
            color: white;
            padding: 100px 0 80px;
            position: relative;
            overflow: hidden;
        }

        .hero-contact::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="plant" patternUnits="userSpaceOnUse" width="40" height="40"><path d="M20 8C16 12 16 20 20 24C24 20 24 12 20 8M20 24C16 28 16 36 20 40C24 36 24 28 20 24" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23plant)"/></svg>') repeat;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Contact Section */
        .contact-section {
            padding: 100px 0;
        }

        .contact-card {
            background: white;
            border-radius: 25px;
            padding: 3rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border-top: 5px solid var(--plantopia-primary);
            transition: all 0.3s ease;
            height: 100%;
        }

        .contact-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(46, 139, 87, 0.15);
        }

        .contact-icon {
            font-size: 3rem;
            color: var(--plantopia-primary);
            margin-bottom: 1.5rem;
        }

        .contact-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--plantopia-primary);
            margin-bottom: 1rem;
        }

        .contact-info {
            color: #666;
            font-size: 1.1rem;
            line-height: 1.7;
        }

        /* Form Styling */
        .form-container {
            background: white;
            border-radius: 25px;
            padding: 3rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border-top: 5px solid var(--plantopia-primary);
        }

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
        }

        .form-control:focus {
            border-color: var(--plantopia-primary);
            box-shadow: 0 0 0 0.25rem rgba(46, 139, 87, 0.15);
            background: white;
            transform: translateY(-2px);
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--plantopia-primary), var(--plantopia-secondary));
            border: none;
            border-radius: 15px;
            padding: 15px 40px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.4s ease;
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

        /* Alert Styling */
        .alert {
            border-radius: 15px;
            border: none;
            padding: 20px 25px;
            margin-bottom: 2rem;
            font-weight: 500;
        }

        .alert-success {
            background: linear-gradient(45deg, var(--plantopia-accent), var(--plantopia-light));
            color: var(--plantopia-dark);
        }

        .alert-danger {
            background: linear-gradient(45deg, #dc3545, #c82333);
            color: white;
        }

        /* Map Section */
        .map-section {
            background: #f8f9fa;
            padding: 80px 0;
        }

        .map-container {
            background: white;
            border-radius: 25px;
            padding: 2rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border-top: 5px solid var(--plantopia-primary);
        }

        .map-placeholder {
            background: linear-gradient(135deg, var(--plantopia-light), var(--plantopia-primary));
            height: 400px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
        }

        /* FAQ Section */
        .faq-section {
            padding: 80px 0;
        }

        .accordion-item {
            border: none;
            margin-bottom: 1rem;
            border-radius: 15px !important;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .accordion-header button {
            background: var(--plantopia-primary);
            color: white;
            font-weight: 600;
            border: none;
            padding: 20px 25px;
            box-shadow: none !important;
            /* Remove blue glow */
        }

        .accordion-header button:not(.collapsed) {
            background: white;
            color: var(--plantopia-primary) !important;
            border-bottom: 2px solid var(--plantopia-primary);
        }

        /* Fix arrow color */
        .accordion-button::after {
            filter: brightness(0) invert(1);
            /* White arrow */
            transition: all 0.3s ease;
        }

        .accordion-button:not(.collapsed)::after {
            filter: none;
            /* Default (dark/green) arrow for white background */
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%232E8B57'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        }

        .accordion-body {
            background: white;
            padding: 25px;
            color: #666;
            line-height: 1.7;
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

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .contact-card,
            .form-container {
                padding: 2rem;
                margin-bottom: 2rem;
            }

            .map-placeholder {
                height: 300px;
                font-size: 1.2rem;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Plantopia</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/live-data') }}">البيانات المباشرة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">من نحن</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('contact') }}">اتصل بنا</a>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-2"></i>
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                @if(Auth::user()->hasRole('admin'))
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                            <i class="fas fa-tachometer-alt me-2"></i>لوحة التحكم
                                        </a></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('garden') }}">
                                        <i class="fas fa-leaf me-2"></i>حديقتي
                                    </a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="fas fa-user me-2"></i>الملف الشخصي
                                    </a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>تسجيل الدخول
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-1"></i>إنشاء حساب
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-contact">
        <div class="container">
            <div class="hero-content fade-in">
                <h1 class="hero-title">تواصل معنا</h1>
                <p class="hero-subtitle">
                    نحن هنا لمساعدتك في رحلتك مع النباتات. تواصل معنا لأي استفسار أو اقتراح
                    وسنكون سعداء للرد عليك في أقرب وقت ممكن
                </p>
            </div>
        </div>
    </section>
    <!-- Contact Information -->
    <section class="contact-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="contact-card text-center fade-in">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h3 class="contact-title">موقعنا</h3>
                        <div class="contact-info">
                            المنوفية، مصر<br>
                            شبين الكوم، شارع الاستاد<br>
                            عمارة رقم 3
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="contact-card text-center fade-in">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h3 class="contact-title">اتصل بنا</h3>
                        <div class="contact-info">
                            <a href="tel:+201003831471" class="text-decoration-none">
                                +20 100 383 1471
                            </a><br>
                            <a href="tel:+201234567890" class="text-decoration-none">
                                +20 123 456 7890
                            </a><br>
                            متاح 24/7
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="contact-card text-center fade-in">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3 class="contact-title">راسلنا</h3>
                        <div class="contact-info">
                            <a href="mailto:info@plantopia.com" class="text-decoration-none">
                                info@plantopia.com
                            </a><br>
                            <a href="mailto:support@plantopia.com" class="text-decoration-none">
                                support@plantopia.com
                            </a><br>
                            نرد خلال 24 ساعة
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="form-container fade-in">
                        <div class="text-center mb-4">
                            <h2 style="color: var(--plantopia-primary); font-weight: 700; margin-bottom: 1rem;">
                                <i class="fas fa-paper-plane me-3"></i>
                                أرسل لنا رسالة
                            </h2>
                            <p style="color: #666; font-size: 1.1rem;">
                                املأ النموذج أدناه وسنتواصل معك في أقرب وقت ممكن
                            </p>
                        </div>

                        <!-- AJAX Response Container -->
                        <div id="form-messages" class="mb-4"></div>

                        <!-- Display Validation Errors -->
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

                        <form id="contactForm" method="POST" action="{{ route('contact.send') }}">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">
                                        <i class="fas fa-user me-2"></i>
                                        الاسم الكامل
                                    </label>
                                    <input type="text" name="name" id="name"
                                        class="form-control"
                                        value="{{ old('name') }}" placeholder="أدخل اسمك الكامل">
                                    <div class="invalid-feedback" id="error-name"></div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope me-2"></i>
                                        البريد الإلكتروني
                                    </label>
                                    <input type="email" name="email" id="email"
                                        class="form-control"
                                        value="{{ old('email') }}" placeholder="أدخل بريدك الإلكتروني">
                                    <div class="invalid-feedback" id="error-email"></div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="subject" class="form-label">
                                    <i class="fas fa-tag me-2"></i>
                                    الموضوع
                                </label>
                                <select name="subject" id="subject" class="form-control">
                                    <option value="">اختر الموضوع</option>
                                    <option value="استفسار عام" {{ old('subject') == 'استفسار عام' ? 'selected' : '' }}>استفسار عام</option>
                                    <option value="دعم تقني" {{ old('subject') == 'دعم تقني' ? 'selected' : '' }}>دعم تقني</option>
                                    <option value="اقتراح" {{ old('subject') == 'اقتراح' ? 'selected' : '' }}>اقتراح</option>
                                    <option value="شكوى" {{ old('subject') == 'شكوى' ? 'selected' : '' }}>شكوى</option>
                                    <option value="شراكة" {{ old('subject') == 'شراكة' ? 'selected' : '' }}>شراكة</option>
                                </select>
                                <div class="invalid-feedback" id="error-subject"></div>
                            </div>

                            <div class="mb-4">
                                <label for="message" class="form-label">
                                    <i class="fas fa-comment me-2"></i>
                                    الرسالة
                                </label>
                                <textarea name="message" id="message" rows="6"
                                    class="form-control"
                                    placeholder="اكتب رسالتك هنا...">{{ old('message') }}</textarea>
                                <div class="invalid-feedback" id="error-message"></div>
                            </div>

                            <div class="text-center">
                                <button type="submit" id="submitBtn" class="btn btn-primary">
                                    <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                    <span class="btn-text"><i class="fas fa-paper-plane me-2"></i>إرسال الرسالة</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 style="color: var(--plantopia-primary); font-size: 2.5rem; font-weight: 700;">موقعنا على الخريطة
                </h2>
                <p style="color: #666; font-size: 1.2rem;">تفضل بزيارتنا في مقرنا الرئيسي</p>
            </div>

            <div class="map-container fade-in">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d110502.60389552708!2d31.18842358514159!3d30.0596184702878!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14583fa60b21beeb%3A0x79df74f1f455d836!2zQ2Fpcm8sIENhaXJvIEdvdmVybm9yYXRl!5e0!3m2!1sen!2seg!4v1620000000000!5m2!1sen!2seg"
                    width="100%" height="450" style="border:0; border-radius: 20px;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 style="color: var(--plantopia-primary); font-size: 2.5rem; font-weight: 700;">الأسئلة الشائعة</h2>
                <p style="color: #666; font-size: 1.2rem;">إجابات على أكثر الأسئلة شيوعاً</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion fade-in" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse1">
                                    <i class="fas fa-seedling me-3"></i>
                                    ما هو Plantopia؟
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Plantopia هو نظام متكامل لإدارة ومراقبة النباتات يساعدك في العناية بحديقتك بأفضل
                                    طريقة ممكنة.
                                    نوفر أدوات ذكية لمراقبة الحرارة والرطوبة ونمو النباتات مع تقارير مفصلة وتنبيهات
                                    ذكية.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse2">
                                    <i class="fas fa-chart-line me-3"></i>
                                    كيف تعمل البيانات المباشرة؟
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    نستخدم أجهزة استشعار متطورة لمراقبة الظروف البيئية للنباتات في الوقت الفعلي.
                                    البيانات تُحدث كل بضع ثوانٍ وتُعرض في رسوم بيانية تفاعلية سهلة الفهم.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse3">
                                    <i class="fas fa-mobile-alt me-3"></i>
                                    هل يمكنني استخدام النظام على الهاتف؟
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    نعم، النظام مصمم ليعمل بشكل مثالي على جميع الأجهزة - الهواتف الذكية والأجهزة اللوحية
                                    وأجهزة الكمبيوتر.
                                    يمكنك الوصول لحديقتك الرقمية من أي مكان وفي أي وقت.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse4">
                                    <i class="fas fa-bell me-3"></i>
                                    ما هي التنبيهات الذكية؟
                                </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    التنبيهات الذكية تخبرك عندما تحتاج نباتاتك للري أو التسميد أو تغيير الظروف البيئية.
                                    يمكنك تخصيص التنبيهات حسب نوع النبات ومتطلباته الخاصة.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse5">
                                    <i class="fas fa-headset me-3"></i>
                                    كيف يمكنني الحصول على الدعم؟
                                </button>
                            </h2>
                            <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    يمكنك التواصل معنا عبر النموذج أعلاه، أو الاتصال بنا مباشرة، أو إرسال بريد إلكتروني.
                                    فريق الدعم متاح 24/7 للإجابة على استفساراتك ومساعدتك في أي مشكلة.
                                </div>
                            </div>
                        </div>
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

        // Form validation enhancement
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('form');
            const inputs = form.querySelectorAll('input, textarea, select');

            inputs.forEach(input => {
                input.addEventListener('blur', function () {
                    if (this.value.trim() !== '') {
                        this.classList.add('is-valid');
                        this.classList.remove('is-invalid');
                    }
                });

                input.addEventListener('focus', function () {
                    this.classList.remove('is-invalid');
                });
            });
        });
    </script>
    <script>
        document.getElementById('contactForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const form = this;
            const submitBtn = document.getElementById('submitBtn');
            const spinner = submitBtn.querySelector('.spinner-border');
            const btnText = submitBtn.querySelector('.btn-text');
            const messageDiv = document.getElementById('form-messages');

            // Disable button and show spinner
            submitBtn.disabled = true;
            spinner.classList.remove('d-none');
            // btnText.classList.add('d-none'); // Optional: hide text

            // Clear previous errors
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
            messageDiv.innerHTML = '';

            const formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Success
                        messageDiv.innerHTML = `
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            ${data.message}
                        </div>
                    `;
                        form.reset();
                    } else if (data.errors) {
                        // Validation Errors
                        Object.keys(data.errors).forEach(key => {
                            const input = document.getElementById(key);
                            if (input) {
                                input.classList.add('is-invalid');
                                const errorDiv = document.getElementById(`error-${key}`);
                                if (errorDiv) {
                                    errorDiv.textContent = data.errors[key][0];
                                }
                            }
                        });
                    } else {
                        // General Error
                        messageDiv.innerHTML = `
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            ${data.message || 'حدث خطأ غير متوقع'}
                        </div>
                    `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    messageDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        حدث خطأ. يرجى التحقق من اتصالك بالإنترنت.
                    </div>
                `;
                })
                .finally(() => {
                    // Re-enable button
                    submitBtn.disabled = false;
                    spinner.classList.add('d-none');
                    // btnText.classList.remove('d-none');
                });
        });
    </script>
</body>

</html>