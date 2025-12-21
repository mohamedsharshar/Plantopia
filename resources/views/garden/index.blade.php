<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>حديقتي - Plantopia</title>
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
            --dark: #1f2937; 
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Cairo', sans-serif; background: #f8fafc; min-height: 100vh; }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--plantopia-primary) 0%, var(--plantopia-secondary) 50%, var(--plantopia-dark) 100%);
            color: white;
            min-height: 40vh;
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
        .hero-title { font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem; }
        .hero-subtitle { font-size: 1.1rem; opacity: 0.9; margin-bottom: 0; }
        
        .main-content { position: relative; z-index: 10; margin-top: -60px; }
        
        /* Cards */
        .stat-card { background: white; border-radius: 1rem; padding: 1.25rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: all 0.3s; height: 100%; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(46,139,87,0.15); }
        .stat-icon { width: 50px; height: 50px; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }
        .stat-icon.plants { background: linear-gradient(135deg, var(--plantopia-light), #a7f3d0); color: var(--plantopia-dark); }
        .stat-icon.water { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #d97706; }
        .stat-icon.excellent { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #2563eb; }
        .stat-icon.good { background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: #4f46e5; }
        
        /* Plant Cards */
        .plant-card { background: white; border-radius: 1.25rem; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: all 0.3s; height: 100%; }
        .plant-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(46,139,87,0.15); }
        .plant-img { height: 180px; background: linear-gradient(135deg, var(--plantopia-light), #ecfdf5); display: flex; align-items: center; justify-content: center; font-size: 4rem; position: relative; }
        .plant-img img { width: 100%; height: 100%; object-fit: cover; }
        .plant-body { padding: 1.25rem; }
        .plant-name { font-size: 1.1rem; font-weight: 700; color: var(--dark); margin-bottom: 0.25rem; }
        .plant-location { font-size: 0.85rem; color: #6b7280; }
        .status-badge { display: inline-block; padding: 0.3rem 0.75rem; border-radius: 2rem; font-size: 0.75rem; font-weight: 600; }
        .status-excellent { background: var(--plantopia-light); color: var(--plantopia-dark); }
        .status-good { background: #dbeafe; color: #1e40af; }
        .status-fair { background: #fef3c7; color: #92400e; }
        .status-poor { background: #fee2e2; color: #991b1b; }
        .status-warning { background: #fef3c7; color: #92400e; }
        .plant-actions { display: flex; gap: 0.5rem; margin-top: 1rem; }
        .action-btn { width: 36px; height: 36px; border-radius: 0.5rem; border: none; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; }
        .action-btn:hover { transform: scale(1.1); }
        .action-btn.water { background: #dbeafe; color: #2563eb; }
        .action-btn.stop-water { background: #fee2e2; color: #dc2626; }
        .action-btn.auto { background: #fef3c7; color: #d97706; }
        .action-btn.edit { background: #e0e7ff; color: #4f46e5; }
        .action-btn.delete { background: #fecaca; color: #b91c1c; }
        
        /* Add Plant Card */
        .add-plant-card { background: white; border: 2px dashed #d1d5db; border-radius: 1.25rem; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 280px; cursor: pointer; transition: all 0.3s; }
        .add-plant-card:hover { border-color: var(--plantopia-primary); background: #f0fdf4; }
        .add-plant-card i { font-size: 2.5rem; color: var(--plantopia-primary); margin-bottom: 1rem; }
        .add-plant-card span { color: var(--plantopia-primary); font-weight: 600; }
        
        /* Sensor Panel */
        .sensor-panel { background: white; border-radius: 1.25rem; padding: 1.5rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 1.5rem; }
        .sensor-panel h5 { font-weight: 700; color: var(--dark); margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem; }
        .sensor-item { display: flex; align-items: center; padding: 1rem; background: #f8fafc; border-radius: 0.75rem; margin-bottom: 0.75rem; }
        .sensor-item:last-child { margin-bottom: 0; }
        .sensor-icon { width: 45px; height: 45px; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; margin-left: 1rem; }
        .sensor-icon.temp { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #d97706; }
        .sensor-icon.humidity { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #2563eb; }
        .sensor-icon.soil { background: linear-gradient(135deg, var(--plantopia-light), #a7f3d0); color: var(--plantopia-dark); }
        .sensor-value { font-size: 1.5rem; font-weight: 700; color: var(--dark); }
        .sensor-label { font-size: 0.8rem; color: #6b7280; }
        .sensor-status { font-size: 0.75rem; padding: 0.2rem 0.6rem; border-radius: 1rem; font-weight: 600; }
        .status-ok { background: var(--plantopia-light); color: var(--plantopia-dark); }
        .status-warn { background: #fef3c7; color: #92400e; }
        .status-bad { background: #fee2e2; color: #991b1b; }
        
        /* Pump Control */
        .pump-control { background: linear-gradient(135deg, #f0fdf4, #ecfdf5); border-radius: 0.75rem; padding: 1rem; text-align: center; }
        .pump-status { font-size: 1.1rem; font-weight: 700; margin-bottom: 0.75rem; }
        .pump-btns { display: flex; gap: 0.5rem; }
        .pump-btn { flex: 1; padding: 0.6rem; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .pump-btn.on { background: var(--plantopia-primary); color: white; }
        .pump-btn.on:hover { background: var(--plantopia-dark); }
        .pump-btn.off { background: #fee2e2; color: #dc2626; }
        .pump-btn.off:hover { background: #fecaca; }
        
        /* Chart */
        .chart-container { height: 200px; }
        
        /* Connection */
        .connection-badge { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.4rem 1rem; border-radius: 2rem; font-size: 0.85rem; font-weight: 600; }
        .connection-badge.connected { background: var(--plantopia-light); color: var(--plantopia-dark); }
        .connection-badge.disconnected { background: #fee2e2; color: #991b1b; }
        .live-dot { width: 8px; height: 8px; border-radius: 50%; background: currentColor; animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
        
        /* Modal */
        .modal-content { border-radius: 1.25rem; border: none; }
        .modal-header { background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-dark)); color: white; border-radius: 1.25rem 1.25rem 0 0; }
        .modal-header .btn-close { filter: brightness(0) invert(1); }
        .form-control, .form-select { border-radius: 0.75rem; padding: 0.75rem 1rem; border: 1px solid #e5e7eb; }
        .form-control:focus, .form-select:focus { border-color: var(--plantopia-primary); box-shadow: 0 0 0 3px rgba(46,139,87,0.1); }
        
        /* Footer */
        .footer { background: var(--plantopia-dark); color: white; padding: 2rem 0; margin-top: 3rem; }
        
        /* Buttons */
        .btn-success { background: var(--plantopia-primary) !important; border-color: var(--plantopia-primary) !important; }
        .btn-success:hover { background: var(--plantopia-dark) !important; border-color: var(--plantopia-dark) !important; }
        .btn-outline-success { color: var(--plantopia-primary) !important; border-color: var(--plantopia-primary) !important; }
        .btn-outline-success:hover { background: var(--plantopia-primary) !important; color: white !important; }
        .text-success { color: var(--plantopia-primary) !important; }
    </style>
</head>
<body>
    @include('partials.public-navbar')

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content text-center">
                <h1 class="hero-title">مرحباً، {{ Auth::user()->name }} 👋</h1>
                <p class="hero-subtitle">إليك نظرة عامة على حالة حديقتك اليوم</p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container main-content">
        <div id="alertContainer"></div>

        <!-- Stats Row -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon plants"><i class="fas fa-leaf"></i></div>
                        <div class="me-3">
                            <div class="h3 fw-bold mb-0">{{ $stats['total'] }}</div>
                            <small class="text-muted">نباتات مسجلة</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon water"><i class="fas fa-tint"></i></div>
                        <div class="me-3">
                            <div class="h3 fw-bold mb-0">{{ $stats['needs_watering'] }}</div>
                            <small class="text-muted">تحتاج ري</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon excellent"><i class="fas fa-heart"></i></div>
                        <div class="me-3">
                            <div class="h3 fw-bold mb-0">{{ $stats['excellent'] }}</div>
                            <small class="text-muted">حالة ممتازة</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon good"><i class="fas fa-smile"></i></div>
                        <div class="me-3">
                            <div class="h3 fw-bold mb-0">{{ $stats['good'] }}</div>
                            <small class="text-muted">حالة جيدة</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Plants Section -->
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold mb-0"><i class="fas fa-seedling text-success me-2"></i>نباتاتي</h4>
                    <button class="btn btn-success rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addPlantModal">
                        <i class="fas fa-plus me-2"></i>إضافة نبات
                    </button>
                </div>

                <div class="row g-3">
                    @forelse($plants as $plant)
                    <div class="col-md-6" id="plant-{{ $plant->id }}">
                        <div class="plant-card">
                            <div class="plant-img">
                                @if($plant->image)
                                    <img src="{{ Storage::url($plant->image) }}" alt="{{ $plant->name }}">
                                @else
                                    🌱
                                @endif
                            </div>
                            <div class="plant-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="plant-name">{{ $plant->name }}</div>
                                        <div class="plant-location"><i class="fas fa-map-marker-alt me-1"></i>{{ $plant->location ?? 'غير محدد' }}</div>
                                    </div>
                                    @if($plant->needsWatering())
                                        <span class="status-badge status-warning">تحتاج ري 💧</span>
                                    @else
                                        <span class="status-badge status-{{ $plant->health_status }}">
                                            @switch($plant->health_status)
                                                @case('excellent') ممتازة @break
                                                @case('good') جيدة @break
                                                @case('fair') متوسطة @break
                                                @case('poor') ضعيفة @break
                                            @endswitch
                                        </span>
                                    @endif
                                </div>
                                @if($plant->type)
                                    <small class="text-muted d-block mt-1">{{ $plant->type }}</small>
                                @endif
                                <div class="plant-actions">
                                    <button class="action-btn water" title="تشغيل السقي" onclick="startWatering({{ $plant->id }})"><i class="fas fa-tint"></i></button>
                                    <button class="action-btn stop-water" title="إيقاف السقي" onclick="stopWatering()"><i class="fas fa-stop"></i></button>
                                    <button class="action-btn auto" title="وضع تلقائي" onclick="setAutoMode()"><i class="fas fa-robot"></i></button>
                                    <button class="action-btn edit" title="تعديل" onclick="editPlant({{ $plant->id }})"><i class="fas fa-edit"></i></button>
                                    <button class="action-btn delete" title="حذف" onclick="deletePlant({{ $plant->id }}, '{{ $plant->name }}')"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="add-plant-card" data-bs-toggle="modal" data-bs-target="#addPlantModal">
                            <i class="fas fa-plus-circle"></i>
                            <span>أضف أول نبتة لحديقتك!</span>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Sensor Panel -->
                <div class="sensor-panel">
                    <h5><i class="fas fa-broadcast-tower text-primary"></i> بيانات السنسور
                        <span class="connection-badge connected me-auto" id="sensorConnection">
                            <span class="live-dot"></span> متصل
                        </span>
                    </h5>
                    
                    <div class="sensor-item">
                        <div class="sensor-icon temp"><i class="fas fa-thermometer-half"></i></div>
                        <div class="flex-grow-1">
                            <div class="sensor-value" id="liveTemp">--°C</div>
                            <div class="sensor-label">درجة الحرارة</div>
                        </div>
                        <span class="sensor-status" id="tempStatus">--</span>
                    </div>
                    
                    <div class="sensor-item">
                        <div class="sensor-icon humidity"><i class="fas fa-tint"></i></div>
                        <div class="flex-grow-1">
                            <div class="sensor-value" id="liveHumidity">--%</div>
                            <div class="sensor-label">رطوبة الجو</div>
                        </div>
                        <span class="sensor-status" id="humidityStatus">--</span>
                    </div>
                    
                    <div class="sensor-item">
                        <div class="sensor-icon soil"><i class="fas fa-seedling"></i></div>
                        <div class="flex-grow-1">
                            <div class="sensor-value" id="liveSoil">--%</div>
                            <div class="sensor-label">رطوبة التربة</div>
                        </div>
                        <span class="sensor-status" id="soilStatus">--</span>
                    </div>
                    
                    <div class="pump-control mt-3">
                        <div class="pump-status">💧 المضخة: <span id="pumpStatus">--</span></div>
                        <div class="pump-mode mb-2"><small>الوضع: <span id="pumpMode" class="fw-bold">--</span></small></div>
                        <div class="pump-btns">
                            <button class="pump-btn on" onclick="controlPump('on')"><i class="fas fa-play me-1"></i>تشغيل</button>
                            <button class="pump-btn off" onclick="controlPump('off')"><i class="fas fa-stop me-1"></i>إيقاف</button>
                        </div>
                        <button class="btn btn-outline-warning btn-sm w-100 mt-2" onclick="setAutoMode()">
                            <i class="fas fa-robot me-1"></i>الوضع التلقائي
                        </button>
                    </div>
                    
                    <div class="text-center mt-3">
                        <small class="text-muted" id="lastUpdate">آخر تحديث: --</small>
                    </div>
                </div>

                <!-- Chart -->
                <div class="sensor-panel">
                    <h5><i class="fas fa-chart-line text-success"></i> سجل الحرارة</h5>
                    <div class="chart-container"><canvas id="tempChart"></canvas></div>
                </div>

                <!-- Quick Actions -->
                <div class="sensor-panel">
                    <h5><i class="fas fa-bolt text-warning"></i> إجراءات سريعة</h5>
                    @php $needsWater = $plants->filter(fn($p) => $p->needsWatering())->take(3); @endphp
                    @forelse($needsWater as $plant)
                    <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded mb-2">
                        <div>
                            <strong>{{ $plant->name }}</strong>
                            <small class="text-danger d-block">تحتاج ري!</small>
                        </div>
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-primary" onclick="startWatering({{ $plant->id }})" title="سقي"><i class="fas fa-tint"></i></button>
                            <button class="btn btn-sm btn-danger" onclick="stopWatering()" title="إيقاف"><i class="fas fa-stop"></i></button>
                            <button class="btn btn-sm btn-warning" onclick="setAutoMode()" title="تلقائي"><i class="fas fa-robot"></i></button>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-3">
                        <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                        <p class="text-muted mb-0">كل النباتات بخير! 🎉</p>
                    </div>
                    @endforelse
                    <a href="/live-data" class="btn btn-outline-success w-100 mt-2"><i class="fas fa-chart-area me-2"></i>البيانات المباشرة</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Plant Modal -->
    <div class="modal fade" id="addPlantModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>إضافة نبتة جديدة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addPlantForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">اسم النبتة *</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">النوع</label>
                                <input type="text" class="form-control" name="type" placeholder="مثال: نعناع، ريحان">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الموقع</label>
                                <input type="text" class="form-control" name="location" placeholder="مثال: الشرفة">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">تاريخ الزراعة</label>
                                <input type="date" class="form-control" name="planted_at">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">فترة الري (أيام)</label>
                                <input type="number" class="form-control" name="watering_frequency" value="3" min="1" max="30">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الحالة الصحية</label>
                            <select class="form-select" name="health_status">
                                <option value="excellent">ممتازة 🌟</option>
                                <option value="good" selected>جيدة 😊</option>
                                <option value="fair">متوسطة 😐</option>
                                <option value="poor">ضعيفة 😟</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">صورة النبتة</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ملاحظات</label>
                            <textarea class="form-control" name="notes" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-success"><i class="fas fa-plus me-2"></i>إضافة</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Plant Modal -->
    <div class="modal fade" id="editPlantModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>تعديل النبتة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editPlantForm" enctype="multipart/form-data">
                    <input type="hidden" name="plant_id" id="editPlantId">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">اسم النبتة *</label>
                            <input type="text" class="form-control" name="name" id="editName" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">النوع</label>
                                <input type="text" class="form-control" name="type" id="editType">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الموقع</label>
                                <input type="text" class="form-control" name="location" id="editLocation">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">تاريخ الزراعة</label>
                                <input type="date" class="form-control" name="planted_at" id="editPlantedAt">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">فترة الري (أيام)</label>
                                <input type="number" class="form-control" name="watering_frequency" id="editWateringFreq" min="1" max="30">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الحالة الصحية</label>
                            <select class="form-select" name="health_status" id="editHealthStatus">
                                <option value="excellent">ممتازة 🌟</option>
                                <option value="good">جيدة 😊</option>
                                <option value="fair">متوسطة 😐</option>
                                <option value="poor">ضعيفة 😟</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">صورة جديدة (اختياري)</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ملاحظات</label>
                            <textarea class="form-control" name="notes" id="editNotes" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-warning"><i class="fas fa-save me-2"></i>حفظ التعديلات</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer text-center">
        <div class="container">
            <p class="mb-0">🌱 Plantopia - نظام ذكي لرعاية النباتات © {{ date('Y') }}</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let tempHistory = [], timeLabels = [];
        const maxPoints = 15;

        // Temperature Chart
        const tempChart = new Chart(document.getElementById('tempChart'), {
            type: 'line',
            data: {
                labels: timeLabels,
                datasets: [{
                    label: 'الحرارة',
                    data: tempHistory,
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245,158,11,0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { min: 0, max: 50 } }
            }
        });

        // Fetch Sensor Data
        async function fetchSensorData() {
            try {
                const res = await fetch('/api/sensor/data');
                const data = await res.json();
                
                if (data.error) {
                    showDisconnected();
                    return;
                }
                
                showConnected();
                updateSensorUI(data);
            } catch (e) {
                showDisconnected();
            }
        }

        function showConnected() {
            const badge = document.getElementById('sensorConnection');
            badge.className = 'connection-badge connected me-auto';
            badge.innerHTML = '<span class="live-dot"></span> متصل';
        }

        function showDisconnected() {
            const badge = document.getElementById('sensorConnection');
            badge.className = 'connection-badge disconnected me-auto';
            badge.innerHTML = '<span class="live-dot"></span> غير متصل';
        }

        function updateSensorUI(data) {
            // Values
            document.getElementById('liveTemp').textContent = data.temperature.toFixed(1) + '°C';
            document.getElementById('liveHumidity').textContent = data.humidity.toFixed(0) + '%';
            document.getElementById('liveSoil').textContent = data.soilMoisture + '%';
            document.getElementById('pumpStatus').textContent = data.pumpStatus ? 'تعمل 💧' : 'متوقفة';
            
            // Pump Mode
            const modeEl = document.getElementById('pumpMode');
            if (data.manualMode) {
                modeEl.textContent = 'يدوي ✋';
                modeEl.className = 'fw-bold text-warning';
            } else {
                modeEl.textContent = 'تلقائي 🤖';
                modeEl.className = 'fw-bold text-success';
            }

            // Temp Status
            const ts = document.getElementById('tempStatus');
            if (data.temperature >= 18 && data.temperature <= 28) {
                ts.textContent = 'مثالية'; ts.className = 'sensor-status status-ok';
            } else {
                ts.textContent = data.temperature < 18 ? 'منخفضة' : 'مرتفعة';
                ts.className = 'sensor-status status-warn';
            }

            // Humidity Status
            const hs = document.getElementById('humidityStatus');
            if (data.humidity >= 40 && data.humidity <= 70) {
                hs.textContent = 'مثالية'; hs.className = 'sensor-status status-ok';
            } else {
                hs.textContent = data.humidity < 40 ? 'جافة' : 'رطبة';
                hs.className = 'sensor-status status-warn';
            }

            // Soil Status
            const ss = document.getElementById('soilStatus');
            if (data.soilMoisture < 30) {
                ss.textContent = 'جافة'; ss.className = 'sensor-status status-bad';
            } else if (data.soilMoisture < 60) {
                ss.textContent = 'متوسطة'; ss.className = 'sensor-status status-warn';
            } else {
                ss.textContent = 'رطبة'; ss.className = 'sensor-status status-ok';
            }

            // Chart Update
            const now = new Date();
            timeLabels.push(now.toLocaleTimeString('ar-EG', {hour:'2-digit', minute:'2-digit'}));
            tempHistory.push(data.temperature);
            if (timeLabels.length > maxPoints) { timeLabels.shift(); tempHistory.shift(); }
            tempChart.update();

            // Last Update
            document.getElementById('lastUpdate').textContent = 'آخر تحديث: ' + now.toLocaleTimeString('ar-EG');
        }

        // Pump Control
        async function controlPump(action) {
            try {
                await fetch(`/api/sensor/pump/${action}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                });
                fetchSensorData();
                showAlert('success', action === 'on' ? 'تم تشغيل المضخة 💧 (وضع يدوي)' : 'تم إيقاف المضخة (وضع يدوي)');
            } catch (e) {
                showAlert('danger', 'فشل التحكم في المضخة');
            }
        }

        // Plant CRUD
        function showAlert(type, message) {
            const container = document.getElementById('alertContainer');
            container.innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>`;
            setTimeout(() => container.innerHTML = '', 3000);
        }

        // Add Plant
        document.getElementById('addPlantForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            
            try {
                const res = await fetch('/garden', {
                    method: 'POST',
                    headers: { 
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                
                const data = await res.json();
                
                if (res.ok && data.success) {
                    showAlert('success', data.message);
                    bootstrap.Modal.getInstance(document.getElementById('addPlantModal')).hide();
                    this.reset();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    // عرض أخطاء الـ validation
                    if (data.errors) {
                        const errorMessages = Object.values(data.errors).flat().join('<br>');
                        showAlert('danger', errorMessages);
                    } else {
                        showAlert('danger', data.message || 'حدث خطأ في إضافة النبتة');
                    }
                }
            } catch (e) {
                console.error('Error:', e);
                showAlert('danger', 'فشل إضافة النبتة - تأكد من الاتصال');
            }
        });

        // Edit Plant
        async function editPlant(id) {
            try {
                const res = await fetch(`/garden/${id}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                
                if (data.success) {
                    const plant = data.plant;
                    document.getElementById('editPlantId').value = plant.id;
                    document.getElementById('editName').value = plant.name;
                    document.getElementById('editType').value = plant.type || '';
                    document.getElementById('editLocation').value = plant.location || '';
                    document.getElementById('editPlantedAt').value = plant.planted_at ? plant.planted_at.split('T')[0] : '';
                    document.getElementById('editWateringFreq').value = plant.watering_frequency || 3;
                    document.getElementById('editHealthStatus').value = plant.health_status || 'good';
                    document.getElementById('editNotes').value = plant.notes || '';
                    
                    new bootstrap.Modal(document.getElementById('editPlantModal')).show();
                }
            } catch (e) {
                showAlert('danger', 'فشل تحميل بيانات النبتة');
            }
        }

        document.getElementById('editPlantForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const id = document.getElementById('editPlantId').value;
            const formData = new FormData(this);
            formData.append('_method', 'PUT');
            
            try {
                const res = await fetch(`/garden/${id}`, {
                    method: 'POST',
                    headers: { 
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json();
                
                if (res.ok && data.success) {
                    showAlert('success', data.message);
                    bootstrap.Modal.getInstance(document.getElementById('editPlantModal')).hide();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    if (data.errors) {
                        const errorMessages = Object.values(data.errors).flat().join('<br>');
                        showAlert('danger', errorMessages);
                    } else {
                        showAlert('danger', data.message || 'حدث خطأ');
                    }
                }
            } catch (e) {
                showAlert('danger', 'فشل تحديث النبتة');
            }
        });
        // Delete Plant
        async function deletePlant(id, name) {
            if (!confirm(`هل أنت متأكد من حذف "${name}"؟`)) return;
            
            try {
                const res = await fetch(`/garden/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                });
                const data = await res.json();
                
                if (data.success) {
                    showAlert('success', data.message);
                    document.getElementById(`plant-${id}`).remove();
                } else {
                    showAlert('danger', data.message || 'حدث خطأ');
                }
            } catch (e) {
                showAlert('danger', 'فشل حذف النبتة');
            }
        }

        // Start Watering - تشغيل البمب وتسجيل السقي
        async function startWatering(plantId) {
            try {
                // تشغيل البمب
                await fetch('/api/sensor/pump/on', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                });
                
                // تسجيل السقي في قاعدة البيانات
                const res = await fetch(`/garden/${plantId}/water`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                });
                const data = await res.json();
                
                showAlert('success', '💧 جاري سقي النبتة... اضغط إيقاف عند الانتهاء');
                fetchSensorData(); // تحديث حالة البمب
            } catch (e) {
                showAlert('danger', 'فشل تشغيل المضخة');
            }
        }

        // Stop Watering - إيقاف البمب
        async function stopWatering() {
            try {
                await fetch('/api/sensor/pump/off', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                });
                
                showAlert('success', '✅ تم إيقاف السقي');
                fetchSensorData();
            } catch (e) {
                showAlert('danger', 'فشل إيقاف المضخة');
            }
        }

        // Set Auto Mode - الوضع التلقائي
        async function setAutoMode() {
            try {
                await fetch('/api/sensor/mode/auto', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken }
                });
                
                showAlert('success', '🤖 تم تفعيل الوضع التلقائي - البمب هتشتغل تلقائياً بناءً على رطوبة التربة');
                fetchSensorData();
            } catch (e) {
                showAlert('danger', 'فشل تفعيل الوضع التلقائي');
            }
        }

        // Start fetching sensor data
        fetchSensorData();
        setInterval(fetchSensorData, 2000);
    </script>
</body>
</html>
