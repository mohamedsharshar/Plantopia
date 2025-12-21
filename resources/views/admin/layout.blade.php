<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Plantopia Admin')</title>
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
            --sidebar-width: 280px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--plantopia-dark) 0%, var(--plantopia-primary) 50%, var(--plantopia-secondary) 100%);
            box-shadow: -5px 0 25px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s ease;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        .sidebar-header {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .sidebar-logo:hover {
            color: var(--plantopia-light);
        }

        .sidebar-logo .logo-icon {
            font-size: 2rem;
        }

        /* Admin Info */
        .admin-info {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .admin-avatar {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .admin-avatar i {
            font-size: 2rem;
            color: white;
        }

        .admin-name {
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .admin-role {
            color: var(--plantopia-light);
            font-size: 0.85rem;
        }

        /* Navigation */
        .sidebar-nav {
            padding: 15px 0;
        }

        .nav-section {
            padding: 10px 20px 5px;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            padding: 12px 20px;
            margin: 3px 15px;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(-5px);
        }

        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .sidebar .nav-link i {
            width: 22px;
            text-align: center;
            font-size: 1.1rem;
        }

        .nav-badge {
            margin-right: auto;
            background: var(--plantopia-accent);
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.75rem;
        }

        /* Main Content */
        .main-wrapper {
            margin-right: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* Top Header */
        .top-header {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .breadcrumb-nav {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .breadcrumb-nav .current-date {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: none;
            background: #f0f2f5;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .header-btn:hover {
            background: var(--plantopia-primary);
            color: white;
        }

        /* Main Content Area */
        .main-content {
            padding: 30px;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-title {
            color: var(--plantopia-dark);
            font-weight: 700;
            font-size: 1.75rem;
            margin-bottom: 5px;
        }

        .page-description {
            color: #6c757d;
            font-size: 0.95rem;
            margin: 0;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary));
            color: white;
            border-radius: 15px 15px 0 0 !important;
            border: none;
            padding: 18px 25px;
            font-weight: 600;
        }

        .card-body {
            padding: 25px;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary));
            border: none;
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--plantopia-secondary), var(--plantopia-dark));
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(46, 139, 87, 0.4);
        }

        /* Tables */
        .table {
            margin-bottom: 0;
        }

        .table th {
            background: var(--plantopia-primary);
            color: white;
            border: none;
            padding: 15px;
            font-weight: 600;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
            border-color: #f0f2f5;
        }

        .table tbody tr:hover {
            background: #f8f9fa;
        }

        /* Stats Cards */
        .stats-card {
            background: linear-gradient(135deg, var(--plantopia-primary), var(--plantopia-secondary));
            color: white;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(46, 139, 87, 0.3);
        }

        .stats-card .icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .stats-card .number {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 10px 0;
        }

        .stats-card .label {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* Alerts */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(50, 205, 50, 0.15), rgba(152, 251, 152, 0.15));
            color: var(--plantopia-dark);
            border-right: 4px solid var(--plantopia-accent);
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.15), rgba(220, 53, 69, 0.1));
            color: #721c24;
            border-right: 4px solid #dc3545;
        }

        /* Mobile Toggle */
        .mobile-toggle {
            display: none;
            position: fixed;
            bottom: 20px;
            left: 20px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--plantopia-primary);
            color: white;
            border: none;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
            z-index: 1001;
            cursor: pointer;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-right: 0;
            }

            .mobile-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 15px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .top-header {
                padding: 10px 15px;
            }
        }
    </style>

    @yield('styles')
</head>

<body>
    @php $unreadMessages = \App\Models\ContactMessage::where('is_read', false)->count(); @endphp
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">
                <span class="logo-icon">🌿</span>
                <span>Plantopia</span>
            </a>
        </div>

        <div class="admin-info">
            <div class="admin-avatar">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="admin-name">{{ auth()->user()->name }}</div>
            <div class="admin-role">
                @if(auth()->user()->hasRole('admin'))
                    <i class="fas fa-crown me-1"></i> مدير النظام
                @else
                    <i class="fas fa-user me-1"></i> مستخدم
                @endif
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section">القائمة الرئيسية</div>

            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                href="{{ route('admin.dashboard') }}">
                <i class="fas fa-tachometer-alt"></i>
                <span>لوحة التحكم</span>
            </a>

            <div class="nav-section">إدارة المستخدمين</div>

            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                href="{{ route('admin.users.index') }}">
                <i class="fas fa-users"></i>
                <span>المستخدمين</span>
                <span class="nav-badge">{{ \App\Models\User::count() }}</span>
            </a>

            <a class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}"
                href="{{ route('admin.roles.index') }}">
                <i class="fas fa-user-shield"></i>
                <span>الأدوار والصلاحيات</span>
            </a>

            <div class="nav-section">التواصل</div>

            <a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}"
                href="{{ route('admin.messages.index') }}">
                <i class="fas fa-envelope"></i>
                <span>الرسائل</span>
                @if($unreadMessages > 0)
                <span class="nav-badge bg-danger">{{ $unreadMessages }}</span>
                @endif
            </a>

            <a class="nav-link {{ request()->routeIs('admin.subscribers.*') ? 'active' : '' }}"
                href="{{ route('admin.subscribers.index') }}">
                <i class="fas fa-users"></i>
                <span>المشتركين</span>
                <span class="nav-badge">{{ \App\Models\Subscriber::count() }}</span>
            </a>

            <div class="nav-section">إجراءات سريعة</div>

            <a class="nav-link" href="{{ route('admin.users.create') }}">
                <i class="fas fa-user-plus"></i>
                <span>إضافة مستخدم</span>
            </a>

            <a class="nav-link" href="{{ route('admin.roles.create') }}">
                <i class="fas fa-plus-circle"></i>
                <span>إضافة دور</span>
            </a>

            <div class="nav-section">روابط خارجية</div>

            <a class="nav-link" href="{{ url('/') }}" target="_blank">
                <i class="fas fa-globe"></i>
                <span>زيارة الموقع</span>
            </a>

            <form action="{{ route('admin.logout') }}" method="POST" class="mt-3 mx-3">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    تسجيل الخروج
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Header -->
        <header class="top-header">
            <div class="breadcrumb-nav">
                <span class="current-date">
                    <i class="fas fa-calendar-alt me-2"></i>
                    {{ now()->locale('ar')->translatedFormat('l، d F Y') }}
                </span>
            </div>
            <div class="header-actions">
                <a href="{{ url('/') }}" target="_blank" class="header-btn" title="زيارة الموقع">
                    <i class="fas fa-external-link-alt"></i>
                </a>
                <a href="{{ route('admin.messages.index') }}" class="header-btn position-relative" title="الرسائل">
                    <i class="fas fa-bell"></i>
                    @if($unreadMessages > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                        {{ $unreadMessages > 99 ? '99+' : $unreadMessages }}
                    </span>
                    @endif
                </a>
                <a href="{{ route('admin.profile.edit') }}" class="header-btn" title="الإعدادات">
                    <i class="fas fa-cog"></i>
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Alerts -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Page Header -->
            <div class="page-header">
                <div>
                    <h1 class="page-title">@yield('page-title', 'لوحة التحكم')</h1>
                    <p class="page-description">@yield('page-description', 'مرحباً بك في لوحة تحكم Plantopia')</p>
                </div>
                <div>
                    @yield('page-actions')
                </div>
            </div>

            <!-- Page Content -->
            @yield('content')
        </main>
    </div>

    <!-- Mobile Toggle Button -->
    <button class="mobile-toggle" id="mobileToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Mobile sidebar toggle
        document.getElementById('mobileToggle').addEventListener('click', function () {
            document.getElementById('sidebar').classList.toggle('active');
            this.querySelector('i').classList.toggle('fa-bars');
            this.querySelector('i').classList.toggle('fa-times');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function (e) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('mobileToggle');

            if (window.innerWidth <= 992) {
                if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
                    sidebar.classList.remove('active');
                    toggle.querySelector('i').classList.add('fa-bars');
                    toggle.querySelector('i').classList.remove('fa-times');
                }
            }
        });
    </script>

    @yield('scripts')
</body>

</html>