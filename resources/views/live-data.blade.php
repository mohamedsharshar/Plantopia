<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>البيانات المباشرة - Plantopia</title>
    <link rel="icon" href="{{ asset('images/leaf.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --plantopia-primary: #2E8B57;
            --plantopia-secondary: #228B22;
            --plantopia-accent: #32CD32;
            --plantopia-light: #98FB98;
            --plantopia-dark: #1B5E20;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #1f2937;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Cairo', sans-serif; background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%); min-height: 100vh; }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--plantopia-primary) 0%, var(--plantopia-secondary) 50%, var(--plantopia-dark) 100%);
            color: white;
            min-height: 45vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding-top: 80px;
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
        .hero-content { position: relative; z-index: 2; }
        .hero-title { font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem; }
        .hero-subtitle { font-size: 1.1rem; opacity: 0.9; margin-bottom: 0; }
        .live-dot { width: 12px; height: 12px; background: #fbbf24; border-radius: 50%; animation: pulse-dot 2s infinite; }
        .live-dot.connected { background: var(--plantopia-accent); }
        .live-dot.disconnected { background: #f87171; animation: none; }
        @keyframes pulse-dot { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.3); opacity: 0.7; } }
        .sensor-card { background: white; border-radius: 1.25rem; padding: 1.5rem; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s; height: 100%; }
        .sensor-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(46,139,87,0.15); }
        .sensor-icon { width: 60px; height: 60px; border-radius: 1rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1rem; }
        .sensor-icon.temp { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #d97706; }
        .sensor-icon.humidity { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #2563eb; }
        .sensor-icon.soil { background: linear-gradient(135deg, var(--plantopia-light), #a7f3d0); color: var(--plantopia-dark); }
        .sensor-icon.pump { background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: #4f46e5; }
        .sensor-value { font-size: 2.25rem; font-weight: 700; color: var(--dark); }
        .sensor-label { color: #6b7280; font-size: 0.9rem; }
        .sensor-status { display: inline-block; padding: 0.3rem 0.9rem; border-radius: 2rem; font-size: 0.8rem; font-weight: 600; margin-top: 0.75rem; }
        .status-good { background: var(--plantopia-light); color: var(--plantopia-dark); }
        .status-warning { background: #fef3c7; color: #92400e; }
        .status-danger { background: #fee2e2; color: #991b1b; }
        .chart-card { background: white; border-radius: 1.25rem; padding: 1.5rem; box-shadow: 0 4px 15px rgba(0,0,0,0.08); margin-bottom: 1.5rem; }
        .chart-card h5 { color: var(--dark); font-weight: 600; margin-bottom: 1rem; }
        .chart-container { height: 280px; }
        .gauge-container { height: 180px; position: relative; }
        .gauge-value { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 1.5rem; font-weight: 700; }
        .pump-btn { flex: 1; padding: 0.6rem; border: none; border-radius: 0.75rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .pump-btn.on { background: var(--plantopia-primary); color: white; }
        .pump-btn.on:hover { background: var(--plantopia-dark); }
        .pump-btn.off { background: #fee2e2; color: #dc2626; }
        .pump-btn.off:hover { background: #fecaca; }
        .connection-alert { background: #fef2f2; border: 1px solid #fecaca; border-radius: 1rem; padding: 1rem; margin-bottom: 1.5rem; display: none; }
        .connection-alert.show { display: flex; align-items: center; gap: 1rem; }
        .main-content { padding: 2rem 0; margin-top: -60px; position: relative; z-index: 10; }
        .connection-badge { display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(255,255,255,0.2); padding: 0.5rem 1rem; border-radius: 2rem; backdrop-filter: blur(10px); }
        
        /* Footer */
        .footer { background: var(--plantopia-dark); color: white; padding: 2rem 0; margin-top: 3rem; }
    </style>
</head>
<body>
    @include('partials.public-navbar')

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="hero-content">
                        <h1 class="hero-title"><i class="fas fa-broadcast-tower me-3"></i>البيانات المباشرة</h1>
                        <p class="hero-subtitle">مراقبة حية لحالة النباتات والتحكم في نظام الري من السنسور المتصل</p>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                    <div class="connection-badge">
                        <span class="live-dot" id="liveDot"></span>
                        <span class="fw-semibold" id="connectionStatus">جاري الاتصال...</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container main-content">
        <div class="connection-alert" id="connectionAlert">
            <i class="fas fa-exclamation-triangle text-danger"></i>
            <span id="alertMessage">السنسور غير متصل</span>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-3 col-md-6">
                <div class="sensor-card text-center">
                    <div class="sensor-icon temp"><i class="fas fa-thermometer-half"></i></div>
                    <div class="sensor-value" id="tempValue">--°C</div>
                    <div class="sensor-label">درجة الحرارة</div>
                    <div class="sensor-status" id="tempStatus">--</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="sensor-card text-center">
                    <div class="sensor-icon humidity"><i class="fas fa-tint"></i></div>
                    <div class="sensor-value" id="humidityValue">--%</div>
                    <div class="sensor-label">رطوبة الجو</div>
                    <div class="sensor-status" id="humidityStatus">--</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="sensor-card text-center">
                    <div class="sensor-icon soil"><i class="fas fa-seedling"></i></div>
                    <div class="sensor-value" id="soilValue">--%</div>
                    <div class="sensor-label">رطوبة التربة</div>
                    <div class="sensor-status" id="soilStatus">--</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="sensor-card text-center">
                    <div class="sensor-icon pump"><i class="fas fa-faucet"></i></div>
                    <div class="sensor-value" id="pumpValue">--</div>
                    <div class="sensor-label">المضخة</div>
                    <div class="sensor-status" id="pumpStatusBadge">--</div>
                    <div class="d-flex gap-2 mt-3">
                        <button class="pump-btn on" onclick="controlPump('on')"><i class="fas fa-play me-1"></i>تشغيل</button>
                        <button class="pump-btn off" onclick="controlPump('off')"><i class="fas fa-stop me-1"></i>إيقاف</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="chart-card">
                    <h5><i class="fas fa-chart-area text-primary me-2"></i>سجل القراءات</h5>
                    <div class="chart-container"><canvas id="mainChart"></canvas></div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="chart-card">
                    <h5><i class="fas fa-info-circle text-success me-2"></i>ملخص البيانات</h5>
                    <div class="text-center py-3">
                        <div class="h3 fw-bold text-primary" id="lastUpdateTime">--:--</div>
                        <small class="text-muted">آخر تحديث</small>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="h5 fw-bold text-danger" id="maxTemp">--</div>
                            <small class="text-muted">أعلى</small>
                        </div>
                        <div class="col-4">
                            <div class="h5 fw-bold text-primary" id="avgTemp">--</div>
                            <small class="text-muted">متوسط</small>
                        </div>
                        <div class="col-4">
                            <div class="h5 fw-bold text-info" id="minTemp">--</div>
                            <small class="text-muted">أقل</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-4">
                <div class="chart-card">
                    <h5><i class="fas fa-thermometer-half text-warning me-2"></i>مقياس الحرارة</h5>
                    <div class="gauge-container"><canvas id="tempGauge"></canvas><div class="gauge-value" id="tempGaugeVal">--</div></div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="chart-card">
                    <h5><i class="fas fa-tint text-primary me-2"></i>مقياس الرطوبة</h5>
                    <div class="gauge-container"><canvas id="humidityGauge"></canvas><div class="gauge-value" id="humidityGaugeVal">--</div></div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="chart-card">
                    <h5><i class="fas fa-seedling text-success me-2"></i>مقياس التربة</h5>
                    <div class="gauge-container"><canvas id="soilGauge"></canvas><div class="gauge-value" id="soilGaugeVal">--</div></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let tempHistory = [], humidityHistory = [], soilHistory = [], timeLabels = [];
        const maxPoints = 25;

        // Main Chart
        const mainChart = new Chart(document.getElementById('mainChart'), {
            type: 'line',
            data: {
                labels: timeLabels,
                datasets: [
                    { label: 'الحرارة °C', data: tempHistory, borderColor: '#f59e0b', backgroundColor: 'rgba(245,158,11,0.1)', tension: 0.4, fill: true },
                    { label: 'رطوبة الجو %', data: humidityHistory, borderColor: '#3b82f6', backgroundColor: 'rgba(59,130,246,0.1)', tension: 0.4, fill: true },
                    { label: 'رطوبة التربة %', data: soilHistory, borderColor: '#2E8B57', backgroundColor: 'rgba(46,139,87,0.1)', tension: 0.4, fill: true }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' } }, scales: { y: { min: 0, max: 100 } } }
        });

        // Gauges
        function createGauge(id, color) {
            return new Chart(document.getElementById(id), {
                type: 'doughnut',
                data: { datasets: [{ data: [0, 100], backgroundColor: [color, '#e5e7eb'], borderWidth: 0, cutout: '75%' }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { enabled: false } } }
            });
        }
        const tempGauge = createGauge('tempGauge', '#f59e0b');
        const humidityGauge = createGauge('humidityGauge', '#3b82f6');
        const soilGauge = createGauge('soilGauge', '#2E8B57');

        async function fetchData() {
            try {
                const res = await fetch('/api/sensor/data');
                const data = await res.json();
                if (data.error) { showError(data.message); return; }
                hideError();
                updateUI(data);
            } catch (e) { showError('فشل الاتصال'); }
        }

        function showError(msg) {
            document.getElementById('connectionAlert').classList.add('show');
            document.getElementById('alertMessage').textContent = msg;
            document.getElementById('connectionStatus').textContent = 'غير متصل';
            document.getElementById('liveDot').classList.add('disconnected');
            document.getElementById('liveDot').classList.remove('connected');
        }

        function hideError() {
            document.getElementById('connectionAlert').classList.remove('show');
            document.getElementById('connectionStatus').textContent = 'متصل';
            document.getElementById('liveDot').classList.add('connected');
            document.getElementById('liveDot').classList.remove('disconnected');
        }

        function updateUI(data) {
            document.getElementById('tempValue').textContent = data.temperature.toFixed(1) + '°C';
            document.getElementById('humidityValue').textContent = data.humidity.toFixed(0) + '%';
            document.getElementById('soilValue').textContent = data.soilMoisture + '%';
            document.getElementById('pumpValue').textContent = data.pumpStatus ? 'تعمل' : 'متوقفة';

            // Statuses
            const ts = document.getElementById('tempStatus');
            if (data.temperature >= 18 && data.temperature <= 28) { ts.textContent = 'مثالية ✓'; ts.className = 'sensor-status status-good'; }
            else if (data.temperature < 18) { ts.textContent = 'منخفضة ❄️'; ts.className = 'sensor-status status-warning'; }
            else { ts.textContent = 'مرتفعة 🔥'; ts.className = 'sensor-status status-danger'; }

            const hs = document.getElementById('humidityStatus');
            if (data.humidity >= 40 && data.humidity <= 70) { hs.textContent = 'مثالية ✓'; hs.className = 'sensor-status status-good'; }
            else { hs.textContent = data.humidity < 40 ? 'جافة' : 'رطبة جداً'; hs.className = 'sensor-status status-warning'; }

            const ss = document.getElementById('soilStatus');
            if (data.soilMoisture < 30) { ss.textContent = 'جافة 🏜️'; ss.className = 'sensor-status status-danger'; }
            else if (data.soilMoisture < 60) { ss.textContent = 'متوسطة'; ss.className = 'sensor-status status-warning'; }
            else { ss.textContent = 'رطبة 💧'; ss.className = 'sensor-status status-good'; }

            const ps = document.getElementById('pumpStatusBadge');
            ps.textContent = data.pumpStatus ? 'جاري الري 💧' : 'في الانتظار';
            ps.className = 'sensor-status ' + (data.pumpStatus ? 'status-good' : 'status-warning');

            // Gauges
            tempGauge.data.datasets[0].data = [data.temperature, 50 - data.temperature];
            tempGauge.update();
            document.getElementById('tempGaugeVal').textContent = data.temperature.toFixed(1) + '°C';

            humidityGauge.data.datasets[0].data = [data.humidity, 100 - data.humidity];
            humidityGauge.update();
            document.getElementById('humidityGaugeVal').textContent = data.humidity.toFixed(0) + '%';

            const soilColor = data.soilMoisture < 30 ? '#ef4444' : (data.soilMoisture < 60 ? '#f59e0b' : '#2E8B57');
            soilGauge.data.datasets[0].data = [data.soilMoisture, 100 - data.soilMoisture];
            soilGauge.data.datasets[0].backgroundColor[0] = soilColor;
            soilGauge.update();
            document.getElementById('soilGaugeVal').textContent = data.soilMoisture + '%';

            // Chart
            const now = new Date();
            timeLabels.push(now.toLocaleTimeString('ar-EG', {hour:'2-digit', minute:'2-digit'}));
            tempHistory.push(data.temperature);
            humidityHistory.push(data.humidity);
            soilHistory.push(data.soilMoisture);
            if (timeLabels.length > maxPoints) { timeLabels.shift(); tempHistory.shift(); humidityHistory.shift(); soilHistory.shift(); }
            mainChart.update();

            // Stats
            document.getElementById('lastUpdateTime').textContent = now.toLocaleTimeString('ar-EG');
            if (tempHistory.length > 0) {
                document.getElementById('maxTemp').textContent = Math.max(...tempHistory).toFixed(1) + '°';
                document.getElementById('minTemp').textContent = Math.min(...tempHistory).toFixed(1) + '°';
                document.getElementById('avgTemp').textContent = (tempHistory.reduce((a,b)=>a+b,0)/tempHistory.length).toFixed(1) + '°';
            }
        }

        async function controlPump(action) {
            try {
                await fetch(`/api/sensor/pump/${action}`, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrfToken } });
                fetchData();
            } catch (e) { alert('فشل التحكم'); }
        }

        fetchData();
        setInterval(fetchData, 2000);
    </script>

    <!-- Footer -->
    <footer class="footer text-center">
        <div class="container">
            <p class="mb-0">🌱 Plantopia - نظام ذكي لرعاية النباتات © {{ date('Y') }}</p>
        </div>
    </footer>
</body>
</html>
