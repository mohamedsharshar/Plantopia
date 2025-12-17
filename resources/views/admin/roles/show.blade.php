@extends('admin.layout')

@section('title', 'عرض الدور - Plantopia Admin')
@section('page-title', 'تفاصيل الدور: {{ $role->name }}')
@section('page-description', 'عرض تفاصيل الدور وصلاحياته')

@section('page-actions')
<div class="btn-group">
    <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-primary">
        <i class="fas fa-edit me-2"></i>
        تعديل
    </a>
    <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">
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
                    <i class="fas fa-user-shield me-2"></i>
                    معلومات الدور
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">اسم الدور</label>
                        <h4>
                            @if($role->name === 'admin')
                                <i class="fas fa-crown text-warning me-2"></i>
                            @else
                                <i class="fas fa-user-tag text-primary me-2"></i>
                            @endif
                            {{ $role->name }}
                        </h4>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">تاريخ الإنشاء</label>
                        <h5>{{ $role->created_at->format('Y-m-d H:i') }}</h5>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-key me-2"></i>
                    الصلاحيات ({{ $role->permissions->count() }})
                </h5>
            </div>
            <div class="card-body">
                @if($role->permissions->count() > 0)
                    <div class="row">
                        @foreach($role->permissions as $permission)
                        <div class="col-md-4 mb-2">
                            <div class="permission-badge">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                {{ $permission->name }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-lock text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">لا توجد صلاحيات مخصصة لهذا الدور</p>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i>
                    المستخدمين بهذا الدور ({{ $role->users->count() }})
                </h5>
            </div>
            <div class="card-body">
                @if($role->users->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>الاسم</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>تاريخ التسجيل</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($role->users as $user)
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
                                    <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-primary">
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
                        <i class="fas fa-users text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">لا يوجد مستخدمين بهذا الدور</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i>
                    إحصائيات
                </h5>
            </div>
            <div class="card-body">
                <div class="stat-item mb-3 p-3 bg-light rounded">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>عدد المستخدمين</span>
                        <span class="badge bg-primary fs-6">{{ $role->users->count() }}</span>
                    </div>
                </div>
                <div class="stat-item mb-3 p-3 bg-light rounded">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>عدد الصلاحيات</span>
                        <span class="badge bg-success fs-6">{{ $role->permissions->count() }}</span>
                    </div>
                </div>
                <div class="stat-item p-3 bg-light rounded">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>آخر تحديث</span>
                        <span class="text-muted small">{{ $role->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-cog me-2"></i>
                    إجراءات سريعة
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-2"></i>
                        تعديل الدور
                    </a>
                    @if($role->name !== 'admin')
                    <form action="{{ route('admin.roles.destroy', $role) }}" method="POST"
                          onsubmit="return confirm('هل أنت متأكد من حذف هذا الدور؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="fas fa-trash me-2"></i>
                            حذف الدور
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
    .permission-badge {
        padding: 10px 15px;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }
    .avatar-sm {
        width: 32px;
        height: 32px;
        font-size: 0.875rem;
    }
</style>
@endsection
