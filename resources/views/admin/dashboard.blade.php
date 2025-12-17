@extends('admin.layout')

@section('title', 'لوحة التحكم - Plantopia Admin')
@section('page-title', 'لوحة التحكم')
@section('page-description')
مرحباً بك {{ auth()->user()->name }} في لوحة تحكم Plantopia
@endsection

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stats-card">
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="number">{{ $stats['users'] }}</div>
            <div class="label">إجمالي المستخدمين</div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stats-card">
            <div class="icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="number">{{ $stats['admins'] }}</div>
            <div class="label">المديرين</div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stats-card">
            <div class="icon">
                <i class="fas fa-user-tag"></i>
            </div>
            <div class="number">{{ $stats['roles'] }}</div>
            <div class="label">الأدوار</div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="stats-card">
            <div class="icon">
                <i class="fas fa-key"></i>
            </div>
            <div class="number">{{ $stats['permissions'] }}</div>
            <div class="label">الصلاحيات</div>
        </div>
    </div>
</div>

<!-- Messages Stats -->
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="stats-card" style="background: linear-gradient(135deg, #17a2b8, #138496);">
            <div class="icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="number">{{ $stats['messages'] }}</div>
            <div class="label">إجمالي الرسائل</div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <a href="{{ route('admin.messages.index') }}" class="text-decoration-none">
            <div class="stats-card" style="background: linear-gradient(135deg, #ffc107, #e0a800);">
                <div class="icon">
                    <i class="fas fa-envelope-open"></i>
                </div>
                <div class="number">{{ $stats['unread_messages'] }}</div>
                <div class="label">رسائل غير مقروءة</div>
            </div>
        </a>
    </div>
</div>

<!-- Welcome Message -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <div style="font-size: 4rem; margin-bottom: 1rem;">🌱</div>
                <h3 class="text-success mb-3">مرحباً بك في Plantopia Admin</h3>
                <p class="lead text-muted mb-4">
                    نظام إدارة متكامل لإدارة المستخدمين والأدوار والصلاحيات
                </p>
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-user-plus me-2"></i>
                                    إضافة مستخدم
                                </a>
                            </div>
                            <div class="col-md-4 mb-2">
                                <a href="{{ route('admin.roles.create') }}" class="btn btn-success btn-sm w-100">
                                    <i class="fas fa-plus me-2"></i>
                                    إضافة دور
                                </a>
                            </div>
                            <div class="col-md-4 mb-2">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-info btn-sm w-100">
                                    <i class="fas fa-list me-2"></i>
                                    عرض المستخدمين
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Users -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i>
                    آخر المستخدمين المسجلين
                </h5>
            </div>
            <div class="card-body">
                @if($recentUsers->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>الاسم</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الأدوار</th>
                                    <th>تاريخ التسجيل</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentUsers as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            {{ $user->name }}
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @forelse($user->roles as $role)
                                            <span class="badge bg-success me-1">{{ $role->name }}</span>
                                        @empty
                                            <span class="text-muted">لا يوجد أدوار</span>
                                        @endforelse
                                    </td>
                                    <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <div style="font-size: 3rem; color: #ddd; margin-bottom: 1rem;">👥</div>
                        <h5>لا يوجد مستخدمين بعد</h5>
                        <p class="text-muted">ابدأ بإضافة أول مستخدم للنظام</p>
                        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i>
                            إضافة مستخدم جديد
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    معلومات النظام
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>إصدار Laravel:</strong>
                    <span class="text-muted">{{ app()->version() }}</span>
                </div>
                <div class="mb-3">
                    <strong>إصدار PHP:</strong>
                    <span class="text-muted">{{ PHP_VERSION }}</span>
                </div>
                <div class="mb-3">
                    <strong>المستخدم الحالي:</strong>
                    <span class="text-success">{{ auth()->user()->name }}</span>
                </div>
                <div class="mb-3">
                    <strong>آخر تسجيل دخول:</strong>
                    <span class="text-muted">{{ now()->format('Y-m-d H:i') }}</span>
                </div>
                
                <hr>
                
                <div class="d-grid gap-2">
                    <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-external-link-alt me-2"></i>
                        زيارة الموقع
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-users me-2"></i>
                        إدارة المستخدمين
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Quick Tips -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-lightbulb me-2"></i>
                    نصائح سريعة
                </h5>
            </div>
            <div class="card-body">
                <div class="small">
                    <div class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        يمكنك إنشاء أدوار مخصصة للمستخدمين
                    </div>
                    <div class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        تحكم في الصلاحيات بدقة عالية
                    </div>
                    <div class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        راقب نشاط المستخدمين بسهولة
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Messages -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-envelope me-2"></i>
                    آخر الرسائل
                </h5>
                <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-light">
                    عرض الكل <i class="fas fa-arrow-left ms-1"></i>
                </a>
            </div>
            <div class="card-body">
                @if($recentMessages->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>الحالة</th>
                                    <th>الاسم</th>
                                    <th>الموضوع</th>
                                    <th>التاريخ</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentMessages as $message)
                                <tr class="{{ !$message->is_read ? 'table-warning' : '' }}">
                                    <td>
                                        @if(!$message->is_read)
                                        <span class="badge bg-danger">جديد</span>
                                        @else
                                        <span class="badge bg-success">مقروء</span>
                                        @endif
                                    </td>
                                    <td>{{ $message->name }}</td>
                                    <td>{{ Str::limit($message->subject, 30) }}</td>
                                    <td><small>{{ $message->created_at->diffForHumans() }}</small></td>
                                    <td>
                                        <a href="{{ route('admin.messages.show', $message) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <div style="font-size: 3rem; color: #ddd;">📭</div>
                        <p class="text-muted mb-0">لا توجد رسائل بعد</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .avatar-sm {
        width: 32px;
        height: 32px;
        font-size: 0.875rem;
    }
</style>
@endsection