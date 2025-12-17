@extends('admin.layout')

@section('title', 'تعديل الدور - Plantopia Admin')
@section('page-title', 'تعديل الدور: {{ $role->name }}')
@section('page-description', 'تعديل بيانات الدور وصلاحياته')

@section('page-actions')
<a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">
    <i class="fas fa-arrow-right me-2"></i>
    العودة للقائمة
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>
                    تعديل بيانات الدور
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.roles.update', $role) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="name" class="form-label">اسم الدور <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name', $role->name) }}"
                               {{ $role->name === 'admin' ? 'readonly' : '' }}
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if($role->name === 'admin')
                            <small class="text-muted">لا يمكن تغيير اسم دور الأدمن</small>
                        @endif
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">الصلاحيات</label>
                        <div class="mb-2">
                            <button type="button" class="btn btn-sm btn-outline-primary" id="selectAll">
                                <i class="fas fa-check-double me-1"></i> تحديد الكل
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAll">
                                <i class="fas fa-times me-1"></i> إلغاء الكل
                            </button>
                        </div>
                        <div class="permissions-grid">
                            @if($permissions->count() > 0)
                                <div class="row">
                                    @foreach($permissions as $permission)
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check permission-item">
                                            <input class="form-check-input permission-checkbox" 
                                                   type="checkbox" 
                                                   name="permissions[]" 
                                                   value="{{ $permission->name }}"
                                                   id="perm_{{ $permission->id }}"
                                                   {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="perm_{{ $permission->id }}">
                                                {{ $permission->name }}
                                            </label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    لا توجد صلاحيات متاحة.
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            حفظ التغييرات
                        </button>
                        <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">
                            إلغاء
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    معلومات الدور
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>تاريخ الإنشاء:</strong>
                    <span class="text-muted">{{ $role->created_at->format('Y-m-d H:i') }}</span>
                </div>
                <div class="mb-3">
                    <strong>آخر تحديث:</strong>
                    <span class="text-muted">{{ $role->updated_at->format('Y-m-d H:i') }}</span>
                </div>
                <div class="mb-3">
                    <strong>عدد المستخدمين:</strong>
                    <span class="badge bg-success">{{ $role->users->count() }}</span>
                </div>
                <div class="mb-3">
                    <strong>عدد الصلاحيات:</strong>
                    <span class="badge bg-info">{{ $role->permissions->count() }}</span>
                </div>
            </div>
        </div>
        
        @if($role->users->count() > 0)
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i>
                    المستخدمين بهذا الدور
                </h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    @foreach($role->users->take(5) as $user)
                    <li class="mb-2">
                        <i class="fas fa-user text-muted me-2"></i>
                        {{ $user->name }}
                    </li>
                    @endforeach
                    @if($role->users->count() > 5)
                    <li class="text-muted">
                        <small>و {{ $role->users->count() - 5 }} آخرين...</small>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('styles')
<style>
    .permission-item {
        padding: 10px;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    .permission-item:hover {
        background: #f8f9fa;
        border-color: var(--plantopia-primary);
    }
    .permission-item .form-check-input:checked + .form-check-label {
        color: var(--plantopia-primary);
        font-weight: 600;
    }
</style>
@endsection

@section('scripts')
<script>
    document.getElementById('selectAll').addEventListener('click', function() {
        document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = true);
    });
    document.getElementById('deselectAll').addEventListener('click', function() {
        document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = false);
    });
</script>
@endsection
