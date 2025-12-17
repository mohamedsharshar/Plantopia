@extends('admin.layout')

@section('title', 'إضافة دور جديد - Plantopia Admin')
@section('page-title', 'إضافة دور جديد')
@section('page-description', 'إنشاء دور جديد وتحديد صلاحياته')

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
                    <i class="fas fa-plus-circle me-2"></i>
                    بيانات الدور الجديد
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.roles.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="name" class="form-label">اسم الدور <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('name') is-invalid @enderror" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               placeholder="مثال: محرر، مشرف، كاتب..."
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">الصلاحيات</label>
                        <div class="permissions-grid">
                            @if($permissions->count() > 0)
                                <div class="row">
                                    @foreach($permissions as $permission)
                                    <div class="col-md-4 mb-2">
                                        <div class="form-check permission-item">
                                            <input class="form-check-input" 
                                                   type="checkbox" 
                                                   name="permissions[]" 
                                                   value="{{ $permission->name }}"
                                                   id="perm_{{ $permission->id }}"
                                                   {{ in_array($permission->name, old('permissions', [])) ? 'checked' : '' }}>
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
                                    لا توجد صلاحيات متاحة. يمكنك إنشاء صلاحيات جديدة من إعدادات النظام.
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            حفظ الدور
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
                    <i class="fas fa-lightbulb me-2"></i>
                    نصائح
                </h5>
            </div>
            <div class="card-body">
                <div class="tip-item mb-3">
                    <i class="fas fa-check-circle text-success me-2"></i>
                    <small>اختر اسماً واضحاً ومعبراً للدور</small>
                </div>
                <div class="tip-item mb-3">
                    <i class="fas fa-check-circle text-success me-2"></i>
                    <small>حدد الصلاحيات المناسبة لهذا الدور</small>
                </div>
                <div class="tip-item mb-3">
                    <i class="fas fa-check-circle text-success me-2"></i>
                    <small>يمكنك تعديل الصلاحيات لاحقاً</small>
                </div>
            </div>
        </div>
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
