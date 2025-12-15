<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>من نحن - Plantopia</title>
    <link rel="icon" href="./images/leaf.png">
    <!-- Bootstrap RTL CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<body>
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
            background-color: #f8f9fa;
            line-height: 1.6;
        }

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
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            font-size: 1.1rem;
            margin: 0 10px;
            padding: 8px 16px !important;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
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
        .hero-about {
            background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary));
            color: white;
            padding: 100px 0 80px;
            position: relative;
            overflow: hidden;
        }

        .hero-about::before {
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

        /* About Section */
        .about-section {
            padding: 100px 0;
        }

        .about-card {
            background: white;
            border-radius: 25px;
            padding: 3rem;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border-top: 5px solid var(--plantopia-primary);
            transition: all 0.3s ease;
        }

        .about-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(46, 139, 87, 0.15);
        }

        .about-card h3 {
            color: var(--plantopia-primary);
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        .about-card p {
            font-size: 1.2rem;
            color: #555;
            line-height: 1.8;
        }

        /* Team Section */
        .team-section {
            background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary));
            padding: 100px 0;
            position: relative;
        }

        .team-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="team" patternUnits="userSpaceOnUse" width="50" height="50"><circle cx="25" cy="25" r="2" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23team)"/></svg>') repeat;
        }

        .section-title {
            color: white;
            font-size: 3rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            z-index: 2;
        }

        .team-member {
            background: rgba(255,255,255,0.95);
            border-radius: 25px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            position: relative;
            z-index: 2;
        }

        .team-member:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        }

        .team-member img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--plantopia-light);
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }

        .team-member:hover img {
            transform: scale(1.05);
            border-color: var(--plantopia-accent);
        }

        .team-member h5 {
            font-size: 1.8rem;
            color: var(--plantopia-primary);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .team-role {
            color: var(--plantopia-secondary);
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .team-description {
            color: #666;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .btn-cv {
            background: linear-gradient(45deg, var(--plantopia-primary), var(--plantopia-secondary));
            color: white;
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .btn-cv:hover {
            background: linear-gradient(45deg, var(--plantopia-secondary), var(--plantopia-accent));
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 139, 87, 0.4);
        }

        /* Skills Section */
        .skills-section {
            background: #f8f9fa;
            padding: 80px 0;
        }

        .skill-item {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            margin-bottom: 2rem;
        }

        .skill-item:hover {
            transform: translateY(-10px);
        }

        .skill-icon {
            font-size: 3rem;
            color: var(--plantopia-primary);
            margin-bottom: 1rem;
        }

        .skill-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--plantopia-dark);
            margin-bottom: 0.5rem;
        }

        /* Footer */
        .footer {
            background: var(--plantopia-dark);
            color: white;
            padding: 60px 0 30px;
        }

        .footer h5 {
            color: var(--plantopia-light);
            font-weight: 600;
            margin-bottom: 1.5rem;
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
            
            .team-member {
                text-align: center;
                padding: 1.5rem;
            }
            
            .team-member img {
                width: 120px;
                height: 120px;
            }
            
            .about-card {
                padding: 2rem;
            }
        }
    </style>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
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
                        <a class="nav-link active" href="{{ route('about') }}">من نحن</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">اتصل بنا</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-2"></i>
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                @if(Auth::user()->hasRole('admin'))
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2"></i>لوحة التحكم
                                    </a></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}">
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
    <section class="hero-about">
        <div class="container">
            <div class="hero-content fade-in">
                <h1 class="hero-title">من نحن</h1>
                <p class="hero-subtitle">
                    نحن فريق متخصص في تطوير حلول تقنية مبتكرة لإدارة النباتات والحدائق
                    بهدف جعل العالم أكثر خضرة وجمالاً
                </p>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-6 mb-4">
                    <div style="background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary)); border-radius: 25px; padding: 2rem; text-align: center;">
                        <div style="font-size: 8rem; margin-bottom: 1rem;">🌱</div>
                        <h3 style="color: white; margin: 0;">رؤيتنا للمستقبل</h3>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-card fade-in">
                        <h3>شركتنا</h3>
                        <p>
                            تأسست شركتنا في عام 2024 بهدف تطوير حلول تقنية متقدمة لإدارة النباتات والحدائق.
                            نحن نؤمن بأن التكنولوجيا يمكن أن تساعد في جعل العالم أكثر خضرة واستدامة.
                        </p>
                        <p>
                            نسعى لتوفير أدوات ذكية وسهلة الاستخدام تساعد المزارعين وهواة البستنة
                            في مراقبة نباتاتهم والعناية بها بأفضل طريقة ممكنة.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <h2 class="section-title">فريق العمل</h2>
            
            <div class="row">
                <!-- Team Member 1 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="team-member text-center fade-in">
                        <img src="./images/sharshar.jpg" alt="Mohamed SharShar">
                        <h5>محمد شرشر</h5>
                        <div class="team-role">مطور Full Stack</div>
                        <p class="team-description">
                            مطور متكامل متخصص في Laravel و PHP و React.js. 
                            شغوف ببناء تطبيقات ويب قابلة للتطوير وعالية الأداء.
                        </p>
                        <a href="./Mohamed SharShar.pdf" class="btn-cv" target="_blank">
                            <i class="fas fa-download me-2"></i>تحميل السيرة الذاتية
                        </a>
                    </div>
                </div>

                <!-- Team Member 2 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="team-member text-center fade-in">
                        <img src="./images/elshrif.jpg" alt="Ahmed Elshrif">
                        <h5>أحمد الشريف</h5>
                        <div class="team-role">مطور Frontend</div>
                        <p class="team-description">
                            مطور واجهات أمامية متخصص في React.js، يركز على إنشاء 
                            واجهات مستخدم بديهية ومتجاوبة تعزز تجربة المستخدم.
                        </p>
                        <a href="#" class="btn-cv" target="_blank">
                            <i class="fas fa-download me-2"></i>تحميل السيرة الذاتية
                        </a>
                    </div>
                </div>

                <!-- Team Member 3 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="team-member text-center fade-in">
                        <img src="./images/Al rashidy.png" alt="Shahd Al Rashidy">
                        <h5>شهد الرشيدي</h5>
                        <div class="team-role">مصممة UI/UX</div>
                        <p class="team-description">
                            مصممة واجهات ومتخصصة في Figma. تتخصص في إنشاء تصاميم 
                            تركز على المستخدم وتجمع بين الوظائفية والجمال.
                        </p>
                        <a href="#" class="btn-cv" target="_blank">
                            <i class="fas fa-download me-2"></i>تحميل السيرة الذاتية
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section class="skills-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 style="color: var(--plantopia-primary); font-size: 2.5rem; font-weight: 700;">خبراتنا التقنية</h2>
                <p style="color: #666; font-size: 1.2rem;">التقنيات والأدوات التي نستخدمها لتطوير حلول مبتكرة</p>
            </div>
            
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="skill-item fade-in">
                        <div class="skill-icon">
                            <i class="fab fa-laravel"></i>
                        </div>
                        <div class="skill-title">Laravel</div>
                        <p>إطار عمل PHP قوي للتطوير السريع</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="skill-item fade-in">
                        <div class="skill-icon">
                            <i class="fab fa-react"></i>
                        </div>
                        <div class="skill-title">React.js</div>
                        <p>مكتبة JavaScript لبناء واجهات تفاعلية</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="skill-item fade-in">
                        <div class="skill-icon">
                            <i class="fas fa-database"></i>
                        </div>
                        <div class="skill-title">MySQL</div>
                        <p>قاعدة بيانات موثوقة وسريعة</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="skill-item fade-in">
                        <div class="skill-icon">
                            <i class="fab fa-figma"></i>
                        </div>
                        <div class="skill-title">Figma</div>
                        <p>أداة تصميم متقدمة للواجهات</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer Section -->
    <footer class="footer bg-dark text-light py-5">
        <div class="container">
            <div class="row">
                <!-- Company Information -->
                <div class="col-md-4">
                    <h5 class="mb-4">About Us</h5>
                    <p>
                        Plantopia brings life to your spaces with a wide variety of plants, expertly curated for every
                        home and office.
                    </p>
                    <p>
                        <strong>Phone:</strong> +20 100 383 1471 <br>
                        <strong>Email:</strong> Plantopi@mail.com
                    </p>
                </div>



                <!-- Social Media -->
                <div class="col-md-3">
                    <h5 class="mb-4">Follow Us</h5>
                    <ul class="list-inline">
                        <li class="list-inline-item">
                            <a href="#" class="text-light"><i class="fab fa-facebook-f"></i></a>
                        </li>
                        <li class="list-inline-item">
                            <a href="#" class="text-light"><i class="fab fa-twitter"></i></a>
                        </li>
                        <li class="list-inline-item">
                            <a href="#" class="text-light"><i class="fab fa-instagram"></i></a>
                        </li>
                        <li class="list-inline-item">
                            <a href="#" class="text-light"><i class="fab fa-linkedin"></i></a>
                        </li>
                    </ul>
                </div>

                <!-- Newsletter Subscription -->
                <div class="col-md-3">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <h5 class="mb-4">Newsletter</h5>
                    <form action="{{ route('subscribe') }}" method="POST" class="d-flex">
                        @csrf
                        <input type="email" name="email" class="form-control me-2" placeholder="Your Email"
                            required>
                        <button type="submit" class="btn btn-success">Subscribe</button>
                    </form>
                    <p class="small mt-3">Stay updated with our latest news and offers.</p>
                </div>


            </div>

            <hr class="bg-secondary">

            <!-- Copyright -->
            <div class="row mt-4">
                <div class="col text-center">
                    <p class="mb-0">
                        © 2024 Plantopia. All Rights Reserved. | <a href="/privacy-policy" class="text-light">Privacy
                            Policy</a>

                    </p>
                </div>
            </div>
        </div>
    </footer>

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

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(46, 139, 87, 0.95)';
            } else {
                navbar.style.background = 'linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary))';
            }
        });
    </script>
</body>

</html>
