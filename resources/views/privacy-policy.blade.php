<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سياسة الخصوصية - Plantopia</title>
    <link rel="icon" href="{{ asset('images/leaf.png') }}">
    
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
            line-height: 1.8;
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
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            font-size: 1.1rem;
            margin: 0 10px;
            padding: 8px 16px !important;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(255,255,255,0.2);
            color: white !important;
            transform: translateY(-2px);
        }

        .dropdown-menu {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: none;
            border-radius: 15px;
        }

        /* Hero Section */
        .hero-privacy {
            background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary));
            color: white;
            padding: 100px 0 80px;
            position: relative;
            overflow: hidden;
        }

        .hero-privacy::before {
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
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Content Section */
        .content-section {
            padding: 100px 0;
        }

        .content-card {
            background: white;
            border-radius: 25px;
            padding: 3rem;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border-top: 5px solid var(--plantopia-primary);
            margin-bottom: 2rem;
        }

        .section-title {
            color: var(--plantopia-primary);
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-left: 15px;
            font-size: 1.5rem;
        }

        .content-text {
            color: #555;
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        .highlight-box {
            background: linear-gradient(45deg, var(--plantopia-light), rgba(46, 139, 87, 0.1));
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
            border-right: 4px solid var(--plantopia-primary);
        }

        .list-item {
            margin-bottom: 10px;
            padding-right: 20px;
            position: relative;
        }

        .list-item::before {
            content: '🌿';
            position: absolute;
            right: 0;
            top: 0;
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
            
            .content-card {
                padding: 2rem;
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
                        <a class="nav-link" href="{{ route('contact') }}">اتصل بنا</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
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
                                <li><hr class="dropdown-divider"></li>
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
    <section class="hero-privacy">
        <div class="container">
            <div class="hero-content fade-in">
                <h1 class="hero-title">سياسة الخصوصية</h1>
                <p class="hero-subtitle">
                    نحن نحترم خصوصيتك ونلتزم بحماية بياناتك الشخصية
                    تعرف على كيفية جمع واستخدام وحماية معلوماتك
                </p>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="content-section">
        <div class="container">
            <!-- مقدمة -->
            <div class="content-card fade-in">
                <h2 class="section-title">
                    <i class="fas fa-shield-alt"></i>
                    مقدمة
                </h2>
                <p class="content-text">
                    في Plantopia، نحن ملتزمون بحماية خصوصيتك وأمان بياناتك الشخصية. تشرح هذه السياسة كيفية جمع واستخدام وحماية المعلومات التي تقدمها لنا عند استخدام موقعنا الإلكتروني وخدماتنا.
                </p>
                <div class="highlight-box">
                    <strong>آخر تحديث:</strong> {{ date('Y-m-d') }}
                </div>
            </div>

            <!-- المعلومات التي نجمعها -->
            <div class="content-card fade-in">
                <h2 class="section-title">
                    <i class="fas fa-database"></i>
                    المعلومات التي نجمعها
                </h2>
                <p class="content-text">نقوم بجمع الأنواع التالية من المعلومات:</p>
                
                <h4 style="color: var(--plantopia-primary); margin: 20px 0 10px;">المعلومات الشخصية:</h4>
                <div class="list-item">الاسم الكامل</div>
                <div class="list-item">عنوان البريد الإلكتروني</div>
                <div class="list-item">رقم الهاتف (اختياري)</div>
                <div class="list-item">معلومات الحساب والملف الشخصي</div>
                
                <h4 style="color: var(--plantopia-primary); margin: 20px 0 10px;">بيانات الاستخدام:</h4>
                <div class="list-item">معلومات الجهاز ونوع المتصفح</div>
                <div class="list-item">عنوان IP والموقع الجغرافي التقريبي</div>
                <div class="list-item">صفحات الموقع التي تزورها</div>
                <div class="list-item">وقت وتاريخ الزيارات</div>
            </div>

            <!-- كيفية استخدام المعلومات -->
            <div class="content-card fade-in">
                <h2 class="section-title">
                    <i class="fas fa-cogs"></i>
                    كيفية استخدام المعلومات
                </h2>
                <p class="content-text">نستخدم المعلومات المجمعة للأغراض التالية:</p>
                
                <div class="list-item">تقديم وتحسين خدماتنا</div>
                <div class="list-item">إنشاء وإدارة حسابك</div>
                <div class="list-item">التواصل معك بشأن الخدمات والتحديثات</div>
                <div class="list-item">تخصيص تجربتك على الموقع</div>
                <div class="list-item">تحليل استخدام الموقع لتحسين الأداء</div>
                <div class="list-item">الامتثال للمتطلبات القانونية</div>
            </div>

            <!-- مشاركة المعلومات -->
            <div class="content-card fade-in">
                <h2 class="section-title">
                    <i class="fas fa-share-alt"></i>
                    مشاركة المعلومات
                </h2>
                <p class="content-text">
                    نحن لا نبيع أو نؤجر أو نشارك معلوماتك الشخصية مع أطراف ثالثة إلا في الحالات التالية:
                </p>
                
                <div class="list-item">بموافقتك الصريحة</div>
                <div class="list-item">لتقديم الخدمات المطلوبة (مثل معالجة المدفوعات)</div>
                <div class="list-item">للامتثال للقوانين أو الأوامر القضائية</div>
                <div class="list-item">لحماية حقوقنا أو سلامة المستخدمين</div>
                
                <div class="highlight-box">
                    <strong>ملاحظة مهمة:</strong> جميع مقدمي الخدمات الخارجيين ملزمون بحماية بياناتك وفقاً لمعايير الأمان العالية.
                </div>
            </div>

            <!-- أمان البيانات -->
            <div class="content-card fade-in">
                <h2 class="section-title">
                    <i class="fas fa-lock"></i>
                    أمان البيانات
                </h2>
                <p class="content-text">نتخذ إجراءات أمنية صارمة لحماية معلوماتك:</p>
                
                <div class="list-item">تشفير البيانات أثناء النقل والتخزين</div>
                <div class="list-item">استخدام خوادم آمنة ومحمية</div>
                <div class="list-item">مراقبة مستمرة للأنشطة المشبوهة</div>
                <div class="list-item">تحديث أنظمة الأمان بانتظام</div>
                <div class="list-item">تدريب الموظفين على أفضل ممارسات الأمان</div>
            </div>

            <!-- حقوقك -->
            <div class="content-card fade-in">
                <h2 class="section-title">
                    <i class="fas fa-user-shield"></i>
                    حقوقك
                </h2>
                <p class="content-text">لديك الحقوق التالية فيما يتعلق ببياناتك الشخصية:</p>
                
                <div class="list-item">الوصول إلى بياناتك الشخصية</div>
                <div class="list-item">تصحيح أو تحديث المعلومات غير الصحيحة</div>
                <div class="list-item">حذف بياناتك الشخصية</div>
                <div class="list-item">تقييد معالجة بياناتك</div>
                <div class="list-item">نقل بياناتك إلى خدمة أخرى</div>
                <div class="list-item">الاعتراض على معالجة بياناتك</div>
                
                <div class="highlight-box">
                    لممارسة أي من هذه الحقوق، يرجى التواصل معنا عبر البريد الإلكتروني: 
                    <strong>privacy@plantopia.com</strong>
                </div>
            </div>

            <!-- ملفات تعريف الارتباط -->
            <div class="content-card fade-in">
                <h2 class="section-title">
                    <i class="fas fa-cookie-bite"></i>
                    ملفات تعريف الارتباط (Cookies)
                </h2>
                <p class="content-text">
                    نستخدم ملفات تعريف الارتباط لتحسين تجربتك على موقعنا. هذه الملفات تساعدنا في:
                </p>
                
                <div class="list-item">تذكر تفضيلاتك وإعداداتك</div>
                <div class="list-item">تحليل كيفية استخدام الموقع</div>
                <div class="list-item">تقديم محتوى مخصص</div>
                <div class="list-item">ضمان أمان الموقع</div>
                
                <p class="content-text">
                    يمكنك التحكم في ملفات تعريف الارتباط من خلال إعدادات متصفحك.
                </p>
            </div>

            <!-- التحديثات -->
            <div class="content-card fade-in">
                <h2 class="section-title">
                    <i class="fas fa-sync-alt"></i>
                    تحديثات السياسة
                </h2>
                <p class="content-text">
                    قد نقوم بتحديث هذه السياسة من وقت لآخر. سنقوم بإشعارك بأي تغييرات مهمة عبر:
                </p>
                
                <div class="list-item">إشعار على الموقع الإلكتروني</div>
                <div class="list-item">رسالة بريد إلكتروني</div>
                <div class="list-item">إشعار في التطبيق (إن وجد)</div>
                
                <p class="content-text">
                    ننصحك بمراجعة هذه السياسة بانتظام للبقاء على اطلاع بأحدث التحديثات.
                </p>
            </div>

            <!-- التواصل -->
            <div class="content-card fade-in">
                <h2 class="section-title">
                    <i class="fas fa-envelope"></i>
                    التواصل معنا
                </h2>
                <p class="content-text">
                    إذا كان لديك أي أسئلة أو استفسارات حول سياسة الخصوصية هذه، يرجى التواصل معنا:
                </p>
                
                <div class="highlight-box">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>البريد الإلكتروني:</strong><br>
                            privacy@plantopia.com<br>
                            info@plantopia.com
                        </div>
                        <div class="col-md-6">
                            <strong>الهاتف:</strong><br>
                            +20 100 383 1471<br>
                            <strong>العنوان:</strong><br>
                            القاهرة، مصر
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