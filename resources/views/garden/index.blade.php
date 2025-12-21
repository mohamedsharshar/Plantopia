<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>حديقتي - Plantopia</title>
    <link rel="icon" href="./images/leaf.png">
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
        body { font-family: 'Cairo', sans-serif; background-color: #f8f9fa; }
        .dashboard-header {
            background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary));
            color: white; padding: 100px 0 50px; margin-bottom: -40px;
        }
        .stat-card {
            background: white; border-radius: 15px; padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05); transition: transform 0.3s ease;
            height: 100%; border-right: 4px solid var(--plantopia-primary);
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon {
            width: 50px; height: 50px; border-radius: 12px;
            background: rgba(46, 139, 87, 0.1); color: var(--plantopia-primary);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; margin-bottom: 1rem;
        }
        .plant-card {
            background: white; border-radius: 20px; overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: all 0.3s ease; height: 100%;
        }
        .plant-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .plant-img { height: 200px; width: 100%; object-fit: cover; background: linear-gradient(135deg, var(--plantopia-light), #e8f5e9);
            display: flex; align-items: center; justify-content: center; font-size: 4rem; }
        .plant-img img { width: 100%; height: 100%; object-fit: cover; }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600; }
        .status-excellent, .status-healthy { background: #d1fae5; color: #065f46; }
        .status-good { background: #dbeafe; color: #1e40af; }
        .status-fair, .status-warning { background: #fef3c7; color: #92400e; }
        .status-poor { background: #fee2e2; color: #991b1b; }
        .action-btn {
            width: 35px; height: 35px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            border: none; cursor: pointer; transition: all 0.2s;
        }
        .action-btn:hover { transform: scale(1.1); }
        .navbar {
            background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary));
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); padding: 1rem 0;
        }
        .navbar-brand { font-size: 2rem; color: white !important; font-weight: 700; }
        .navbar-brand:before { content: '🌱 '; margin-left: 10px; }
        .nav-link { color: rgba(255,255,255,0.9) !important; font-weight: 500; font-size: 1.1rem;
            margin: 0 10px; padding: 8px 16px !important; border-radius: 25px; transition: all 0.3s ease; }
        .nav-link:hover { background: rgba(255,255,255,0.2); color: white !important; }
        .add-plant-card {
            background: white; border: 3px dashed var(--plantopia-primary); border-radius: 20px;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            min-height: 320px; cursor: pointer; transition: all 0.3s;
        }
        .add-plant-card:hover { background: var(--plantopia-light); border-style: solid; }
        .add-plant-card i { font-size: 3rem; color: var(--plantopia-primary); margin-bottom: 15px; }
        .add-plant-card span { color: var(--plantopia-primary); font-weight: 600; font-size: 1.1rem; }
        .modal-header { background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary)); color: white; }
        .modal-content { border-radius: 20px; overflow: hidden; }
        .form-control, .form-select { border-radius: 10px; padding: 12px 15px; }
        .form-control:focus, .form-select:focus { border-color: var(--plantopia-primary); box-shadow: 0 0 0 0.2rem rgba(46,139,87,0.15); }
        .btn-primary { background: var(--plantopia-primary); border: none; }
        .btn-primary:hover { background: var(--plantopia-dark); }
        .footer { background: var(--plantopia-dark); }
    </style>
</head>
<body>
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
        <!-- Alert Messages -->
        <div id="alertContainer" class="mt-3"></div>

        <!-- Stats Row -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-leaf"></i></div>
                    <h3 class="fw-bold">{{ $stats['total'] }}</h3>
                    <p class="text-muted mb-0">نباتات مسجلة</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(234, 179, 8, 0.1); color: #eab308;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3 class="fw-bold">{{ $stats['needs_watering'] }}</h3>
                    <p class="text-muted mb-0">تحتاج ري</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="fw-bold">{{ $stats['excellent'] }}</h3>
                    <p class="text-muted mb-0">حالة ممتازة</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                        <i class="fas fa-smile"></i>
                    </div>
                    <h3 class="fw-bold">{{ $stats['good'] }}</h3>
                    <p class="text-muted mb-0">حالة جيدة</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- My Plants Section -->
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold text-dark">🌱 نباتاتي</h3>
                    <button class="btn btn-outline-success rounded-pill" data-bs-toggle="modal" data-bs-target="#addPlantModal">
                        <i class="fas fa-plus me-2"></i>إضافة نبات
                    </button>
                </div>

                <div class="row g-4">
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
                            <div class="p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h5 class="fw-bold mb-1">{{ $plant->name }}</h5>
                                        <small class="text-muted">{{ $plant->location ?? 'غير محدد' }}</small>
                                    </div>
                                    @if($plant->needsWatering())
                                        <span class="status-badge status-warning">تحتاج ري</span>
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
                                <small class="text-muted d-block mb-2">{{ $plant->type }}</small>
                                @endif
                                <div class="d-flex gap-2 mt-3">
                                    <button class="action-btn btn-primary text-white" title="سقي" onclick="waterPlant({{ $plant->id }})">
                                        <i class="fas fa-tint"></i>
                                    </button>
                                    <button class="action-btn btn-warning text-white" title="تعديل" onclick="editPlant({{ $plant->id }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="action-btn btn-info text-white" title="تفاصيل" onclick="showPlantDetails({{ $plant->id }})">
                                        <i class="fas fa-info"></i>
                                    </button>
                                    <button class="action-btn btn-danger text-white" title="حذف" onclick="deletePlant({{ $plant->id }}, '{{ $plant->name }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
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
                    @php
                        $needsWater = $plants->filter(fn($p) => $p->needsWatering())->take(3);
                    @endphp
                    @forelse($needsWater as $plant)
                    <div class="d-flex align-items-center mb-3 border-bottom pb-2">
                        <div class="stat-icon bg-light text-primary me-3" style="width: 40px; height: 40px; font-size: 1rem;">
                            <i class="fas fa-tint"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0">سقي {{ $plant->name }}</h6>
                            <small class="text-danger">تحتاج ري الآن!</small>
                        </div>
                        <button class="btn btn-sm btn-primary" onclick="waterPlant({{ $plant->id }})">
                            <i class="fas fa-tint"></i>
                        </button>
                    </div>
                    @empty
                    <div class="text-center py-3">
                        <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                        <p class="text-muted mb-0">كل النباتات بخير! 🎉</p>
                    </div>
                    @endforelse
                    <a href="/live-data" class="btn btn-light w-100 text-primary fw-bold mt-2">
                        <i class="fas fa-chart-line me-2"></i>البيانات المباشرة
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Plant Modal -->
    <div class="modal fade" id="addPlantModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>إضافة نبتة جديدة</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="addPlantForm" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">اسم النبتة *</label>
                                <input type="text" name="name" class="form-control" required placeholder="مثال: مونستيرا">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">نوع النبتة</label>
                                <input type="text" name="type" class="form-control" placeholder="مثال: نباتات داخلية">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الموقع</label>
                                <select name="location" class="form-select">
                                    <option value="">اختر الموقع</option>
                                    <option value="الصالون">الصالون</option>
                                    <option value="غرفة النوم">غرفة النوم</option>
                                    <option value="المكتب">المكتب</option>
                                    <option value="الشرفة">الشرفة</option>
                                    <option value="الحديقة">الحديقة</option>
                                    <option value="المطبخ">المطبخ</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">فترة الري (كل كم يوم)</label>
                                <input type="number" name="watering_frequency" class="form-control" value="3" min="1" max="30">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الحالة الصحية</label>
                                <select name="health_status" class="form-select">
                                    <option value="excellent">ممتازة</option>
                                    <option value="good" selected>جيدة</option>
                                    <option value="fair">متوسطة</option>
                                    <option value="poor">ضعيفة</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">تاريخ الزراعة</label>
                                <input type="date" name="planted_at" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">صورة النبتة</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ملاحظات</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="أي ملاحظات إضافية..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-plus me-2"></i>إضافة</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Plant Modal -->
    <div class="modal fade" id="editPlantModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>تعديل النبتة</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="editPlantForm" enctype="multipart/form-data">
                    <input type="hidden" name="plant_id" id="edit_plant_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">اسم النبتة *</label>
                                <input type="text" name="name" id="edit_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">نوع النبتة</label>
                                <input type="text" name="type" id="edit_type" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الموقع</label>
                                <select name="location" id="edit_location" class="form-select">
                                    <option value="">اختر الموقع</option>
                                    <option value="الصالون">الصالون</option>
                                    <option value="غرفة النوم">غرفة النوم</option>
                                    <option value="المكتب">المكتب</option>
                                    <option value="الشرفة">الشرفة</option>
                                    <option value="الحديقة">الحديقة</option>
                                    <option value="المطبخ">المطبخ</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">فترة الري (كل كم يوم)</label>
                                <input type="number" name="watering_frequency" id="edit_watering_frequency" class="form-control" min="1" max="30">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">الحالة الصحية</label>
                                <select name="health_status" id="edit_health_status" class="form-select">
                                    <option value="excellent">ممتازة</option>
                                    <option value="good">جيدة</option>
                                    <option value="fair">متوسطة</option>
                                    <option value="poor">ضعيفة</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">تاريخ الزراعة</label>
                                <input type="date" name="planted_at" id="edit_planted_at" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">صورة جديدة (اختياري)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ملاحظات</label>
                            <textarea name="notes" id="edit_notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>حفظ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer text-light py-5 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; {{ date('Y') }} Plantopia. جميع الحقوق محفوظة.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="{{ route('privacy-policy') }}" class="text-light me-3">سياسة الخصوصية</a>
                    <a href="{{ route('contact') }}" class="text-light">تواصل معنا</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // Chart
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
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: false, min: 15, max: 35 } }
            }
        });

        function showAlert(message, type = 'success') {
            document.getElementById('alertContainer').innerHTML = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>`;
            setTimeout(() => document.querySelector('.alert')?.remove(), 5000);
        }

        // Add Plant
        document.getElementById('addPlantForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            try {
                const response = await fetch('{{ route("garden.store") }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    showAlert(data.message);
                    bootstrap.Modal.getInstance(document.getElementById('addPlantModal')).hide();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert(data.message || 'حدث خطأ', 'danger');
                }
            } catch (error) {
                showAlert('حدث خطأ في الاتصال', 'danger');
            }
        });

        // Water Plant
        async function waterPlant(id) {
            try {
                const response = await fetch(`/garden/${id}/water`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' }
                });
                const data = await response.json();
                if (data.success) {
                    showAlert(data.message);
                    setTimeout(() => location.reload(), 1000);
                }
            } catch (error) {
                showAlert('حدث خطأ', 'danger');
            }
        }

        // Edit Plant
        async function editPlant(id) {
            try {
                const response = await fetch(`/garden/${id}`);
                const data = await response.json();
                if (data.success) {
                    const plant = data.plant;
                    document.getElementById('edit_plant_id').value = plant.id;
                    document.getElementById('edit_name').value = plant.name;
                    document.getElementById('edit_type').value = plant.type || '';
                    document.getElementById('edit_location').value = plant.location || '';
                    document.getElementById('edit_planted_at').value = plant.planted_at ? plant.planted_at.split('T')[0] : '';
                    document.getElementById('edit_watering_frequency').value = plant.watering_frequency;
                    document.getElementById('edit_health_status').value = plant.health_status;
                    document.getElementById('edit_notes').value = plant.notes || '';
                    new bootstrap.Modal(document.getElementById('editPlantModal')).show();
                }
            } catch (error) {
                showAlert('حدث خطأ في جلب البيانات', 'danger');
            }
        }

        // Update Plant
        document.getElementById('editPlantForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const id = document.getElementById('edit_plant_id').value;
            formData.append('_method', 'PUT');
            try {
                const response = await fetch(`/garden/${id}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    showAlert(data.message);
                    bootstrap.Modal.getInstance(document.getElementById('editPlantModal')).hide();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert(data.message || 'حدث خطأ', 'danger');
                }
            } catch (error) {
                showAlert('حدث خطأ في الاتصال', 'danger');
            }
        });

        // Delete Plant
        async function deletePlant(id, name) {
            if (!confirm(`هل أنت متأكد من حذف "${name}"؟`)) return;
            try {
                const response = await fetch(`/garden/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' }
                });
                const data = await response.json();
                if (data.success) {
                    showAlert(data.message);
                    document.getElementById(`plant-${id}`).remove();
                }
            } catch (error) {
                showAlert('حدث خطأ', 'danger');
            }
        }

        // Show Plant Details
        function showPlantDetails(id) {
            editPlant(id); // For now, open edit modal to show details
        }
    </script>
</body>
</html>
