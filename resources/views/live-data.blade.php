<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>البيانات المباشرة - Plantopia</title>
    <link rel="icon" href="./images/leaf.png">
    
    <!-- Bootstrap RTL CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --plantopia-primary: #2E8B57;
            --plantopia-secondary: #228B22;
            --plantopia-accent: #32CD32;
            --plantopia-light: #98FB98;
            --plantopia-dark: #1B5E20;
            --sidebar-width: 280px;
            --sidebar-width-collapsed: 80px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }

        /* Navigation Bar */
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

        /* Main Content */
        .main-content {
            padding: 2rem 0;
        }

        .page-header {
            background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary));
            color: white;
            padding: 3rem 0;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="plant" patternUnits="userSpaceOnUse" width="40" height="40"><path d="M20 8C16 12 16 20 20 24C24 20 24 12 20 8M20 24C16 28 16 36 20 40C24 36 24 28 20 24" fill="rgba(255,255,255,0.05)"/></pattern></defs><rect width="100" height="100" fill="url(%23plant)"/></svg>') repeat;
        }

        .page-header .container {
            position: relative;
            z-index: 2;
        }

        .page-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .page-subtitle {
            font-size: 1.3rem;
            opacity: 0.9;
        }

        /* Stats Cards */
        .stats-row {
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border-top: 4px solid var(--plantopia-primary);
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(46, 139, 87, 0.15);
        }

        .stat-icon {
            font-size: 3rem;
            color: var(--plantopia-primary);
            margin-bottom: 1rem;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--plantopia-primary);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: #666;
            font-size: 1.1rem;
            font-weight: 500;
        }

        .stat-status {
            margin-top: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .status-optimal {
            background: rgba(50, 205, 50, 0.2);
            color: var(--plantopia-dark);
        }

        .status-warning {
            background: rgba(255, 193, 7, 0.2);
            color: #856404;
        }

        .status-danger {
            background: rgba(220, 53, 69, 0.2);
            color: #721c24;
        }

        /* Chart Cards */
        .chart-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            margin-bottom: 2rem;
            border-top: 4px solid var(--plantopia-primary);
        }

        .chart-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(46, 139, 87, 0.15);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f8f9fa;
        }

        .chart-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--plantopia-primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        .metric-value {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--plantopia-primary);
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        /* Live Indicator */
        .live-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(50, 205, 50, 0.2);
            color: var(--plantopia-dark);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .live-dot {
            width: 8px;
            height: 8px;
            background: var(--plantopia-accent);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            
            .page-subtitle {
                font-size: 1.1rem;
            }
            
            .stat-card {
                margin-bottom: 1.5rem;
            }
            
            .chart-container {
                height: 250px;
            }
        }

        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(46, 139, 87, 0.3);
            border-radius: 50%;
            border-top-color: var(--plantopia-primary);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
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
                        <a class="nav-link active" href="{{ url('/live-data') }}">البيانات المباشرة</a>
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
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="page-title">
                        <i class="fas fa-chart-line me-3"></i>
                        البيانات المباشرة
                    </h1>
                    <p class="page-subtitle">
                        مراقبة مستمرة لحالة النباتات والظروف البيئية في الوقت الفعلي
                    </p>
                </div>
                <div class="col-lg-4 text-end">
                    <div class="live-indicator">
                        <div class="live-dot"></div>
                        مباشر الآن
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container main-content">
        <!-- Stats Row -->
        <div class="row stats-row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-thermometer-half"></i>
                    </div>
                    <div class="stat-value" id="temperatureDisplay">22°C</div>
                    <div class="stat-label">درجة الحرارة</div>
                    <div class="stat-status status-optimal" id="temperatureStatus">
                        مثالية
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-tint"></i>
                    </div>
                    <div class="stat-value" id="humidityDisplay">65%</div>
                    <div class="stat-label">الرطوبة</div>
                    <div class="stat-status status-optimal" id="humidityStatus">
                        مثالية
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-sun"></i>
                    </div>
                    <div class="stat-value" id="lightDisplay">850 lux</div>
                    <div class="stat-label">شدة الإضاءة</div>
                    <div class="stat-status status-optimal" id="lightStatus">
                        جيدة
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <div class="stat-value" id="growthDisplay">87%</div>
                    <div class="stat-label">معدل النمو</div>
                    <div class="stat-status status-optimal" id="growthStatus">
                        ممتاز
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row">
            <!-- Temperature Chart -->
            <div class="col-lg-6 mb-4">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">
                            <i class="fas fa-thermometer-half"></i>
                            درجة الحرارة
                        </h3>
                        <div class="loading" id="tempLoading" style="display: none;"></div>
                    </div>
                    <div class="chart-container">
                        <canvas id="temperatureChart"></canvas>
                        <div class="metric-value" id="temperatureValue">22°C</div>
                    </div>
                </div>
            </div>

            <!-- Humidity Chart -->
            <div class="col-lg-6 mb-4">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">
                            <i class="fas fa-tint"></i>
                            الرطوبة
                        </h3>
                        <div class="loading" id="humidityLoading" style="display: none;"></div>
                    </div>
                    <div class="chart-container">
                        <canvas id="humidityChart"></canvas>
                        <div class="metric-value" id="humidityValue">65%</div>
                    </div>
                </div>
            </div>

            <!-- Growth Trends -->
            <div class="col-lg-6 mb-4">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">
                            <i class="fas fa-chart-line"></i>
                            اتجاهات النمو
                        </h3>
                    </div>
                    <div class="chart-container">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Monthly Data -->
            <div class="col-lg-6 mb-4">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">
                            <i class="fas fa-chart-bar"></i>
                            البيانات الشهرية
                        </h3>
                    </div>
                    <div class="chart-container">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Plant Health Metrics -->
            <div class="col-lg-6 mb-4">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">
                            <i class="fas fa-heartbeat"></i>
                            مؤشرات صحة النبات
                        </h3>
                    </div>
                    <div class="chart-container">
                        <canvas id="radarChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Distribution Analysis -->
            <div class="col-lg-6 mb-4">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3 class="chart-title">
                            <i class="fas fa-chart-pie"></i>
                            تحليل التوزيع
                        </h3>
                    </div>
                    <div class="chart-container">
                        <canvas id="polarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>

        // Chart configuration and data
        function createDoughnutChart(canvasId, initialValue, maxValue, optimalRange) {
            const ctx = document.getElementById(canvasId).getContext('2d');
            const data = {
                datasets: [{
                    data: [initialValue, maxValue - initialValue],
                    backgroundColor: [
                        isInOptimalRange(initialValue, optimalRange) ? '#2E8B57' : '#ef4444',
                        '#e9ecef'
                    ],
                    borderWidth: 0,
                    cutout: '75%'
                }]
            };

            return new Chart(ctx, {
                type: 'doughnut',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: false
                        }
                    }
                }
            });
        }

        function isInOptimalRange(value, range) {
            return value >= range.min && value <= range.max;
        }

        function updateStatus(value, range, statusElementId) {
            const statusElement = document.getElementById(statusElementId);
            if (isInOptimalRange(value, range)) {
                statusElement.textContent = 'مثالية';
                statusElement.className = 'stat-status status-optimal';
            } else if (value < range.min) {
                statusElement.textContent = 'منخفضة';
                statusElement.className = 'stat-status status-warning';
            } else {
                statusElement.textContent = 'مرتفعة';
                statusElement.className = 'stat-status status-danger';
            }
        }

        // Shared data for charts
        const labels = ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو'];
        const monthlyData = [12, 19, 15, 25, 22, 30];

        // Initialize all charts
        let temperature = 22;
        let humidity = 65;
        let light = 850;
        let growth = 87;

        const temperatureChart = createDoughnutChart('temperatureChart', temperature, 40, { min: 18, max: 28 });
        const humidityChart = createDoughnutChart('humidityChart', humidity, 100, { min: 60, max: 80 });

        // Line Chart
        const lineChart = new Chart(document.getElementById('lineChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'معدل النمو',
                    data: monthlyData,
                    borderColor: '#2E8B57',
                    backgroundColor: 'rgba(46, 139, 87, 0.2)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#2E8B57',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            font: {
                                family: 'Cairo'
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    }
                }
            }
        });

        // Bar Chart
        const barChart = new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'التقدم الشهري',
                    data: monthlyData,
                    backgroundColor: '#2E8B57',
                    borderColor: '#228B22',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            font: {
                                family: 'Cairo'
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Radar Chart
        const radarChart = new Chart(document.getElementById('radarChart'), {
            type: 'radar',
            data: {
                labels: ['النمو', 'الصحة', 'المغذيات', 'الماء', 'الضوء', 'الحرارة'],
                datasets: [{
                    label: 'الحالة الحالية',
                    data: [8, 7, 6, 8, 9, 7],
                    backgroundColor: 'rgba(46, 139, 87, 0.2)',
                    borderColor: '#2E8B57',
                    pointBackgroundColor: '#228B22',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            font: {
                                family: 'Cairo'
                            }
                        }
                    }
                },
                scales: {
                    r: {
                        beginAtZero: true,
                        max: 10,
                        grid: {
                            color: 'rgba(46, 139, 87, 0.2)'
                        },
                        angleLines: {
                            color: 'rgba(46, 139, 87, 0.2)'
                        }
                    }
                }
            }
        });

        // Polar Area Chart
        const polarChart = new Chart(document.getElementById('polarChart'), {
            type: 'polarArea',
            data: {
                labels: ['الماء', 'المغذيات', 'الضوء', 'الحرارة', 'الرطوبة', 'الحموضة'],
                datasets: [{
                    data: [11, 16, 7, 14, 12, 9],
                    backgroundColor: [
                        '#2E8B57',
                        '#228B22',
                        '#32CD32',
                        '#98FB98',
                        '#1B5E20',
                        '#66BB6A'
                    ],
                    borderColor: '#fff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom',
                        labels: {
                            font: {
                                family: 'Cairo'
                            }
                        }
                    }
                }
            }
        });



        // Update values and charts periodically
        setInterval(() => {
            // Generate random values
            temperature = Math.floor(Math.random() * (35 - 15 + 1)) + 15;
            humidity = Math.floor(Math.random() * (90 - 40 + 1)) + 40;
            light = Math.floor(Math.random() * (1200 - 400 + 1)) + 400;
            growth = Math.floor(Math.random() * (100 - 70 + 1)) + 70;

            // Update temperature chart
            temperatureChart.data.datasets[0].data = [temperature, 40 - temperature];
            temperatureChart.data.datasets[0].backgroundColor = [
                isInOptimalRange(temperature, { min: 18, max: 28 }) ? '#2E8B57' : '#ef4444',
                '#e9ecef'
            ];
            temperatureChart.update();

            // Update humidity chart
            humidityChart.data.datasets[0].data = [humidity, 100 - humidity];
            humidityChart.data.datasets[0].backgroundColor = [
                isInOptimalRange(humidity, { min: 60, max: 80 }) ? '#2E8B57' : '#ef4444',
                '#e9ecef'
            ];
            humidityChart.update();

            // Update displayed values
            document.getElementById('temperatureValue').textContent = `${temperature}°C`;
            document.getElementById('humidityValue').textContent = `${humidity}%`;
            document.getElementById('temperatureDisplay').textContent = `${temperature}°C`;
            document.getElementById('humidityDisplay').textContent = `${humidity}%`;
            document.getElementById('lightDisplay').textContent = `${light} lux`;
            document.getElementById('growthDisplay').textContent = `${growth}%`;

            // Update status indicators
            updateStatus(temperature, { min: 18, max: 28 }, 'temperatureStatus');
            updateStatus(humidity, { min: 60, max: 80 }, 'humidityStatus');
            
            // Update light status
            const lightStatus = document.getElementById('lightStatus');
            if (light >= 800) {
                lightStatus.textContent = 'ممتازة';
                lightStatus.className = 'stat-status status-optimal';
            } else if (light >= 500) {
                lightStatus.textContent = 'جيدة';
                lightStatus.className = 'stat-status status-warning';
            } else {
                lightStatus.textContent = 'ضعيفة';
                lightStatus.className = 'stat-status status-danger';
            }

            // Update growth status
            const growthStatus = document.getElementById('growthStatus');
            if (growth >= 85) {
                growthStatus.textContent = 'ممتاز';
                growthStatus.className = 'stat-status status-optimal';
            } else if (growth >= 70) {
                growthStatus.textContent = 'جيد';
                growthStatus.className = 'stat-status status-warning';
            } else {
                growthStatus.textContent = 'يحتاج تحسين';
                growthStatus.className = 'stat-status status-danger';
            }
        }, 3000);
    </script>
</body>
</html>
