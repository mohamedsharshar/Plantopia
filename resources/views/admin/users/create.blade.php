@extends('admin.layout')

@section('title', 'إضافة مستخدم جديد - Plantopia Admin')
@section('page-title', 'إضافة مستخدم جديد')
@section('page-description', 'إنشاء حساب مستخدم جديد في النظام')

@section('page-actions')
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-right me-2"></i>
        العودة للقائمة
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user-plus me-2"></i>
                    بيانات المستخدم الجديد
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-user me-2"></i>
                                الاسم الكامل
                            </label>
                            <input type="text" 
                                   name="name" 
                                   id="name"
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" 
                                   placeholder="أدخل الاسم الكامل"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-2"></i>
                                البريد الإلكتروني
                            </label>
                            <input type="email" 
                                   name="email" 
                                   id="email"
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email') }}" 
                                   placeholder="user@example.com"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-2"></i>
                                كلمة المرور
                            </label>
                            <input type="password" 
                                   name="password" 
                                   id="password"
                                   class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="أدخل كلمة مرور قوية"
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">يجب أن تكون كلمة المرور 8 أحرف على الأقل</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">
                                <i class="fas fa-lock me-2"></i>
                                تأكيد كلمة المرور
                            </label>
                            <input type="password" 
                                   name="password_confirmation" 
                                   id="password_confirmation"
                                   class="form-control" 
                                   placeholder="أعد إدخال كلمة المرور"
                                   required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-user-tag me-2"></i>
                            الأدوار والصلاحيات
                        </label>
                        <div class="row">
                            @foreach($roles as $role)
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input type="checkbox" 
                                               name="roles[]" 
                                               value="{{ $role->name }}" 
                                               id="role_{{ $role->id }}"
                                               class="form-check-input"
                                               {{ in_array($role->name, old('roles', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="role_{{ $role->id }}">
                                            <span class="badge bg-{{ $role->name === 'admin' ? 'danger' : ($role->name === 'moderator' ? 'warning' : 'success') }} me-2">
                                                {{ $role->name === 'admin' ? 'مدير' : ($role->name === 'moderator' ? 'مشرف' : 'مستخدم') }}
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @error('roles')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                        <div class="form-text">يمكنك اختيار أكثر من دور للمستخدم</div>
                    </div>
                    
                    <!-- حالة التفعيل -->
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-toggle-on me-2"></i>
                            حالة الحساب
                        </label>
                        <div class="form-check form-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   name="is_active" 
                                   id="is_active" 
                                   value="1"
                                   checked
                                   style="width: 3em; height: 1.5em;">
                            <label class="form-check-label ms-2" for="is_active">
                                <span class="status-text">الحساب مفعل</span>
                            </label>
                        </div>
                        <small class="text-muted">إيقاف التفعيل سيمنع المستخدم من تسجيل الدخول</small>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>
                            إلغاء
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            إنشاء المستخدم
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Role Information -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    معلومات الأدوار
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded">
                            <span class="badge bg-danger fs-6 mb-2">مدير</span>
                            <p class="small mb-0">صلاحيات كاملة لإدارة النظام</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded">
                            <span class="badge bg-warning fs-6 mb-2">مشرف</span>
                            <p class="small mb-0">صلاحيات محدودة للإشراف</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 border rounded">
                            <span class="badge bg-success fs-6 mb-2">مستخدم</span>
                            <p class="small mb-0">صلاحيات أساسية للاستخدام</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@section('styles')
<style>
    .form-switch .form-check-input {
        cursor: pointer;
    }
    .form-switch .form-check-input:checked {
        background-color: #2E8B57;
        border-color: #2E8B57;
    }
</style>
@endsection

@section('scripts')
<script>
    document.getElementById('is_active').addEventListener('change', function() {
        const statusText = this.parentElement.querySelector('.status-text');
        statusText.textContent = this.checked ? 'الحساب مفعل' : 'الحساب غير مفعل';
    });
</script>
@endsection