@extends('admin.layout')

@section('title', 'عرض المستخدم - Plantopia Admin')
@section('page-title', 'تفاصيل المستخدم: {{ $user->name }}')
@section('page-description', 'عرض معلومات المستخدم وأدواره')

@section('page-actions')
<div class="btn-group">
    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">
        <i class="fas fa-edit me-2"></i>
        تعديل
    </a>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right me-2"></i>
        العودة
    </a>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>
                    معلومات المستخدم
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small d-block">الاسم الكامل</label>
                        <h4>{{ $user->name }}</h4>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small d-block">البريد الإلكتروني</label>
                        <h5>{{ $user->email }}</h5>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small d-block">تاريخ التسجيل</label>
                        <h5>{{ $user->created_at->format('Y-m-d H:i') }}</h5>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="text-muted small d-block">حالة التفعيل</label>
                        @if($user->email_verified_at)
                            <span class="badge bg-success fs-6">
                                <i class="fas fa-check-circle me-1"></i>
                                مفعل - {{ $user->email_verified_at->format('Y-m-d') }}
                            </span>
                        @else
                            <span class="badge bg-warning fs-6">
                                <i class="fas fa-clock me-1"></i>
                                غير مفعل
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user-shield me-2"></i>
                    الأدوار والصلاحيات
                </h5>
            </div>
            <div class="card-body">
                @if($user->roles->count() > 0)
                    <div class="row">
                        @foreach($user->roles as $role)
                        <div class="col-md-6 mb-3">
                            <div class="role-card p-3 border rounded">
                                <div class="d-flex align-items-center mb-2">
                                    @if($role->name === 'admin')
                                        <i class="fas fa-crown text-warning me-2 fs-4"></i>
                                    @else
                                        <i class="fas fa-user-tag text-primary me-2 fs-4"></i>
                                    @endif
                                    <h5 class="mb-0">{{ $role->name }}</h5>
                                </div>
                                <div class="permissions mt-2">
                                    @if($role->permissions->count() > 0)
                                        @foreach($role->permissions->take(4) as $permission)
                                            <span class="badge bg-light text-dark me-1 mb-1">{{ $permission->name }}</span>
                                        @endforeach
                                        @if($role->permissions->count() > 4)
                                            <span class="badge bg-secondary">+{{ $role->permissions->count() - 4 }}</span>
                                        @endif
                                    @else
                                        <small class="text-muted">لا توجد صلاحيات محددة</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-user-slash text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">لا توجد أدوار مخصصة لهذا المستخدم</p>
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i>
                            إضافة أدوار
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body text-center">
                <div class="avatar-lg bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                    <i class="fas fa-user text-white fs-1"></i>
                </div>
                <h4>{{ $user->name }}</h4>
                <p class="text-muted">{{ $user->email }}</p>
                @foreach($user->roles as $role)
                    <span class="badge bg-{{ $role->name === 'admin' ? 'danger' : 'success' }} me-1">
                        {{ $role->name }}
                    </span>
                @endforeach
            </div>
        </div>
        
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    إحصائيات
                </h5>
            </div>
            <div class="card-body">
                <div class="stat-item mb-3 p-3 bg-light rounded">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>عدد الأدوار</span>
                        <span class="badge bg-primary fs-6">{{ $user->roles->count() }}</span>
                    </div>
                </div>
                <div class="stat-item mb-3 p-3 bg-light rounded">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>مدة العضوية</span>
                        <span class="text-muted">{{ $user->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-cog me-2"></i>
                    إجراءات
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-2"></i>
                        تعديل البيانات
                    </a>
                    @if($user->id !== auth()->id())
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                          onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="fas fa-trash me-2"></i>
                            حذف المستخدم
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .avatar-lg {
        width: 100px;
        height: 100px;
    }
    .role-card {
        transition: all 0.3s ease;
    }
    .role-card:hover {
        border-color: var(--plantopia-primary) !important;
        background: #f8f9fa;
    }
</style>
@endsection
