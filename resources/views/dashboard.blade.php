<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حديقتي - Plantopia</title>
    <link rel="icon" href="{{ asset('images/leaf.png') }}">
    
    <!-- Bootstrap RTL CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --plantopia-primary: #2E8B57;
            --plantopia-secondary: #228B22;
            --plantopia-accent: #32CD32;
            --plantopia-light: #98FB98;
            --plantopia-dark: #1B5E20;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8f9fa;
        }

        /* Dashboard specific styles */
        .dashboard-header {
            background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary));
            color: white;
            padding: 100px 0 50px;
            margin-bottom: -40px;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            height: 100%;
            border-right: 4px solid var(--plantopia-primary);
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: rgba(46, 139, 87, 0.1);
            color: var(--plantopia-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .plant-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
        }

        .plant-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .plant-img {
            height: 200px;
            width: 100%;
            object-fit: cover;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-healthy { background: #d1fae5; color: #065f46; }
        .status-warning { background: #fef3c7; color: #92400e; }

        .action-btn {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .action-btn:hover {
            transform: scale(1.1);
        }

        /* Navigation overwrite */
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
    </style>
</head>

<body>

    <!-- Unified Navbar -->
    @include('partials.public-navbar')

    <!-- Dashboard Header -->
    <section class="dashboard-header text-center">
        <div class="container">
            <h1 class="fw-bold mb-3">مرحباً بك، {{ Auth::user()->name }} 👋</h1>
            <p class="lead opacity-75">إليك نظرة عامة على حالة حديقتك اليوم</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container" style="position: relative; z-index: 10;">
        <!-- Stats Row -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3 class="fw-bold">12</h3>
                    <p class="text-muted mb-0">نباتات مسجلة</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(234, 179, 8, 0.1); color: #eab308;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3 class="fw-bold">2</h3>
                    <p class="text-muted mb-0">تحتاج عناية</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                        <i class="fas fa-tint"></i>
                    </div>
                    <h3 class="fw-bold">الري</h3>
                    <p class="text-muted mb-0">3 مهام اليوم</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(168, 85, 247, 0.1); color: #a855f7;">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3 class="fw-bold">95%</h3>
                    <p class="text-muted mb-0">نباتات صحية</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- My Plants Section -->
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold text-dark">🌱 نباتاتي</h3>
                    <button class="btn btn-outline-success rounded-pill">
                        <i class="fas fa-plus me-2"></i>إضافة نبات
                    </button>
                </div>

                <div class="row g-4">
                    <!-- Plant Card 1 -->
                    <div class="col-md-6">
                        <div class="plant-card">
                            <img src="./images/plant1.png" class="plant-img" alt="Plant">
                            <div class="p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h5 class="fw-bold mb-1">مونستيرا ديليسيوسا</h5>
                                        <small class="text-muted">الصالون</small>
                                    </div>
                                    <span class="status-badge status-healthy">ممتازة</span>
                                </div>
                                <div class="d-flex gap-2 mt-3">
                                    <button class="action-btn btn-primary text-white" title="سقي">
                                        <i class="fas fa-tint"></i>
                                    </button>
                                    <button class="action-btn btn-warning text-white" title="تسميد">
                                        <i class="fas fa-seedling"></i>
                                    </button>
                                    <button class="action-btn btn-info text-white" title="تفاصيل">
                                        <i class="fas fa-info"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Plant Card 2 -->
                    <div class="col-md-6">
                        <div class="plant-card">
                            <img src="./images/plant2.png" class="plant-img" alt="Plant">
                            <div class="p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h5 class="fw-bold mb-1">صبار الألوفيرا</h5>
                                        <small class="text-muted">المكتب</small>
                                    </div>
                                    <span class="status-badge status-warning">تحتاج ري</span>
                                </div>
                                <div class="d-flex gap-2 mt-3">
                                    <button class="action-btn btn-primary text-white" title="سقي">
                                        <i class="fas fa-tint"></i>
                                    </button>
                                    <button class="action-btn btn-warning text-white" title="تسميد">
                                        <i class="fas fa-seedling"></i>
                                    </button>
                                    <button class="action-btn btn-info text-white" title="تفاصيل">
                                        <i class="fas fa-info"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Plant Card 3 -->
                    <div class="col-md-6">
                        <div class="plant-card">
                            <img src="./images/plant3.png" class="plant-img" alt="Plant">
                            <div class="p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h5 class="fw-bold mb-1">نبات العنكبوت</h5>
                                        <small class="text-muted">غرفة النوم</small>
                                    </div>
                                    <span class="status-badge status-healthy">ممتازة</span>
                                </div>
                                <div class="d-flex gap-2 mt-3">
                                    <button class="action-btn btn-primary text-white" title="سقي">
                                        <i class="fas fa-tint"></i>
                                    </button>
                                    <button class="action-btn btn-warning text-white" title="تسميد">
                                        <i class="fas fa-seedling"></i>
                                    </button>
                                    <button class="action-btn btn-info text-white" title="تفاصيل">
                                        <i class="fas fa-info"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar (Live Data & Schedule) -->
            <div class="col-lg-4">
                <!-- Live Monitoring -->
                <div class="bg-white p-4 rounded-4 shadow-sm mb-4">
                    <h5 class="fw-bold mb-3">🌡️ المراقبة الحية</h5>
                    <canvas id="tempChart" height="200"></canvas>
                    <div class="mt-3 text-center">
                        <small class="text-muted">آخر تحديث: منذ دقيقة</small>
                    </div>
                </div>

                <!-- Care Schedule -->
                <div class="bg-white p-4 rounded-4 shadow-sm">
                    <h5 class="fw-bold mb-3">📅 جدول العناية</h5>
                    <div class="d-flex align-items-center mb-3 border-bottom pb-2">
                        <div class="stat-icon bg-light text-primary me-3" style="width: 40px; height: 40px; font-size: 1rem;">
                            <i class="fas fa-tint"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">سقي مونستيرا</h6>
                            <small class="text-muted">اليوم - 5:00 م</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3 border-bottom pb-2">
                        <div class="stat-icon bg-light text-warning me-3" style="width: 40px; height: 40px; font-size: 1rem;">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">تسميد الصبار</h6>
                            <small class="text-muted">غداً - 10:00 ص</small>
                        </div>
                    </div>
                    <button class="btn btn-light w-100 text-primary fw-bold">عرض الجدول الكامل</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2025 Plantopia. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-light me-3">Privacy Policy</a>
                    <a href="#" class="text-light">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Navbar Scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(46, 139, 87, 0.95)';
            } else {
                navbar.style.background = 'linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary))';
            }
        });

        // Chart.js Example
        const ctx = document.getElementById('tempChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['10:00', '11:00', '12:00', '1:00', '2:00'],
                datasets: [{
                    label: 'درجة الحرارة (°C)',
                    data: [22, 24, 25, 23, 22],
                    borderColor: '#2E8B57',
                    tension: 0.4,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: false, min: 15, max: 35 }
                }
            }
        });
    </script>

</body>

</html>