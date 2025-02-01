<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plant Monitoring Dashboard</title>
    <link rel="icon" href="./images/leaf.png">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --sidebar-width: 256px;
            --sidebar-width-collapsed: 80px;
            --primary-color: #059669;
            --hover-color: #047857;
            --bg-color: #f3f4f6;
            --card-bg: #ffffff;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background-color: var(--bg-color);
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            background-color: var(--primary-color);
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            color: white;
            transition: width 0.3s ease;
            padding: 1rem;
            z-index: 1000;
        }

        .sidebar.collapsed {
            width: var(--sidebar-width-collapsed);
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
        }

        .toggle-btn {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 1.25rem;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            color: white;
            text-decoration: none;
            border-radius: 0.375rem;
            transition: background-color 0.2s;
        }

        .nav-item:hover {
            background-color: var(--hover-color);
        }

        .settings-dropdown {
            position: relative;
        }

        .settings-btn {
            width: 100%;
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            border-radius: 0.375rem;
        }

        .settings-btn:hover {
            background-color: var(--hover-color);
        }

        .dropdown-content {
            display: none;
            position: absolute;
            left: 95%;
            top: 0;
            background-color: var(--card-bg);
            min-width: 200px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            border-radius: 0.375rem;
            margin-left: 0.5rem;
        }

        .dropdown-content a {
            color: var(--text-primary);
            padding: 0.75rem 1rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }


        .dropdown-content a:hover {
            background-color: var(--bg-color);
        }

        .settings-dropdown:hover .dropdown-content {
            display: block;
        }

        #main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            width: 100%;
            transition: margin-left 0.3s ease;
        }

        #main-content.expanded {
            margin-left: var(--sidebar-width-collapsed);
        }

        h1 {
            color: var(--text-primary);
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 2rem;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .metric-card {
            background-color: var(--card-bg);
            border-radius: 0.5rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .card-header h3 {
            color: var(--text-primary);
            font-size: 1.125rem;
            font-weight: 600;
        }

        .chart-container {
            position: relative;
            height: 200px;
        }

        .metric-value {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 1.875rem;
            font-weight: bold;
            color: var(--text-primary);
        }

        @media (max-width: 768px) {
            .sidebar {
                width: var(--sidebar-width-collapsed);
            }

            .nav-text {
                display: none;
            }

            #main-content {
                margin-left: var(--sidebar-width-collapsed);
            }

            .metrics-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <i data-lucide="layout-dashboard" class="icon-large"></i>
            <button id="toggleSidebar" class="toggle-btn">←</button>
        </div>

        <nav class="nav-menu">
            <a href={{ route('dashboard') }} class="nav-item">
                <i data-lucide="home"></i>
                <span class="nav-text">Home</span>
            </a>
            <a href={{ url('/about') }} class="nav-item">
                <i data-lucide="info"></i>
                <span class="nav-text">About</span>
            </a>
            <div class="nav-item settings-dropdown">
                <button class="settings-btn">
                    <i data-lucide="settings"></i>
                    <span class="nav-text">Settings</span>
                </button>
                <div class="dropdown-content">
                    <a href={{ route('profile.edit') }}>Profile</a>
                    <a href={{ route('logout') }} class="logout-btn">
                        <i data-lucide="log-out"></i>
                        Logout
                    </a>
                </div>
            </div>
        </nav>
    </div>

    <main id="main-content">
        <h1>Plant Monitoring Dashboard</h1>

        <div class="metrics-grid">
            <div class="metric-card">
                <div class="card-header">
                    <h3>Temperature</h3>
                    <i data-lucide="thermometer"></i>
                </div>
                <div class="chart-container">
                    <canvas id="temperatureChart"></canvas>
                    <div class="metric-value" id="temperatureValue">22°C</div>
                </div>
            </div>

            <div class="metric-card">
                <div class="card-header">
                    <h3>Humidity</h3>
                    <i data-lucide="droplets"></i>
                </div>
                <div class="chart-container">
                    <canvas id="humidityChart"></canvas>
                    <div class="metric-value" id="humidityValue">65%</div>
                </div>
            </div>

            <div class="metric-card">
                <div class="card-header">
                    <h3>Growth Trends</h3>
                    <i data-lucide="trending-up"></i>
                </div>
                <div class="chart-container">
                    <canvas id="lineChart"></canvas>
                </div>
            </div>

            <div class="metric-card">
                <div class="card-header">
                    <h3>Monthly Data</h3>
                    <i data-lucide="bar-chart"></i>
                </div>
                <div class="chart-container">
                    <canvas id="barChart"></canvas>
                </div>
            </div>

            <div class="metric-card">
                <div class="card-header">
                    <h3>Plant Health Metrics</h3>
                    <i data-lucide="activity"></i>
                </div>
                <div class="chart-container">
                    <canvas id="radarChart"></canvas>
                </div>
            </div>

            <div class="metric-card">
                <div class="card-header">
                    <h3>Distribution Analysis</h3>
                    <i data-lucide="pie-chart"></i>
                </div>
                <div class="chart-container">
                    <canvas id="polarChart"></canvas>
                </div>
            </div>

            <div class="metric-card">
                <div class="card-header">
                    <h3>Growth Analysis</h3>
                    <i data-lucide="circle"></i>
                </div>
                <div class="chart-container">
                    <canvas id="bubbleChart"></canvas>
                </div>
            </div>

            <div class="metric-card">
                <div class="card-header">
                    <h3>Correlation Data</h3>
                    <i data-lucide="scatter-chart"></i>
                </div>
                <div class="chart-container">
                    <canvas id="scatterChart"></canvas>
                </div>
            </div>
        </div>
    </main>

    <script>

        // Initialize Lucide icons
        lucide.createIcons();

        // Sidebar toggle functionality
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        const toggleBtn = document.getElementById('toggleSidebar');
        let isOpen = true;

        toggleBtn.addEventListener('click', () => {
            isOpen = !isOpen;
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
            toggleBtn.textContent = isOpen ? '←' : '→';
        });

        // Chart configuration and data
        function createDoughnutChart(canvasId, initialValue, maxValue, optimalRange) {
            const ctx = document.getElementById(canvasId).getContext('2d');
            const data = {
                datasets: [{
                    data: [initialValue, maxValue - initialValue],
                    backgroundColor: [
                        isInOptimalRange(initialValue, optimalRange) ? '#059669' : '#ef4444',
                        '#e2e8f0'
                    ],
                    borderWidth: 0,
                    cutout: '70%'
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

        // Shared data for charts
        const labels = ['January', 'February', 'March', 'April', 'May', 'June'];
        const monthlyData = [12, 19, 3, 5, 2, 3];

        // Initialize all charts
        let temperature = 22;
        let humidity = 65;

        const temperatureChart = createDoughnutChart('temperatureChart', temperature, 30, { min: 18, max: 25 });
        const humidityChart = createDoughnutChart('humidityChart', humidity, 100, { min: 60, max: 80 });

        // Line Chart
        const lineChart = new Chart(document.getElementById('lineChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Growth Rate',
                    data: monthlyData,
                    borderColor: '#059669',
                    backgroundColor: 'rgba(5, 150, 105, 0.2)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true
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
                    label: 'Monthly Progress',
                    data: monthlyData,
                    backgroundColor: '#059669',
                    borderColor: '#047857',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Radar Chart
        const radarChart = new Chart(document.getElementById('radarChart'), {
            type: 'radar',
            data: {
                labels: ['Growth', 'Health', 'Nutrients', 'Water', 'Light', 'Temperature'],
                datasets: [{
                    label: 'Current Status',
                    data: [8, 7, 6, 8, 9, 7],
                    backgroundColor: 'rgba(5, 150, 105, 0.2)',
                    borderColor: '#059669',
                    pointBackgroundColor: '#047857'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Polar Area Chart
        const polarChart = new Chart(document.getElementById('polarChart'), {
            type: 'polarArea',
            data: {
                labels: ['Water', 'Nutrients', 'Light', 'Temperature', 'Humidity', 'pH'],
                datasets: [{
                    data: [11, 16, 7, 14, 12, 9],
                    backgroundColor: [
                        '#059669',
                        '#047857',
                        '#065f46',
                        '#064e3b',
                        '#022c22',
                        '#34d399'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Bubble Chart
        const bubbleChart = new Chart(document.getElementById('bubbleChart'), {
            type: 'bubble',
            data: {
                datasets: [{
                    label: 'Growth Correlation',
                    data: [
                        { x: 10, y: 20, r: 15 },
                        { x: 15, y: 10, r: 10 },
                        { x: 20, y: 30, r: 25 },
                        { x: 25, y: 15, r: 20 },
                        { x: 30, y: 25, r: 15 }
                    ],
                    backgroundColor: 'rgba(5, 150, 105, 0.6)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        beginAtZero: true
                    },
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Scatter Chart
        const scatterChart = new Chart(document.getElementById('scatterChart'), {
            type: 'scatter',
            data: {
                datasets: [{
                    label: 'Temperature vs Growth',
                    data: [
                        { x: 15, y: 20 },
                        { x: 18, y: 25 },
                        { x: 20, y: 30 },
                        { x: 22, y: 35 },
                        { x: 25, y: 40 }
                    ],
                    backgroundColor: '#059669'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        beginAtZero: true
                    },
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Update values and charts periodically
        setInterval(() => {
            // Generate random values
            temperature = Math.floor(Math.random() * (30 - 10 + 1)) + 10;
            humidity = Math.floor(Math.random() * (100 - 40 + 1)) + 40;

            // Update temperature chart
            temperatureChart.data.datasets[0].data = [temperature, 30 - temperature];
            temperatureChart.data.datasets[0].backgroundColor = [
                isInOptimalRange(temperature, { min: 18, max: 25 }) ? '#059669' : '#ef4444',
                '#e2e8f0'
            ];
            temperatureChart.update();

            // Update humidity chart
            humidityChart.data.datasets[0].data = [humidity, 100 - humidity];
            humidityChart.data.datasets[0].backgroundColor = [
                isInOptimalRange(humidity, { min: 60, max: 80 }) ? '#059669' : '#ef4444',
                '#e2e8f0'
            ];
            humidityChart.update();

            // Update displayed values
            document.getElementById('temperatureValue').textContent = `${temperature}°C`;
            document.getElementById('humidityValue').textContent = `${humidity}%`;
        }, 2000);
    </script>
</body>
</html>
