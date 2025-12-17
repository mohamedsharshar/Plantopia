@extends('admin.layout')

@section('title', 'تعديل المستخدم - Plantopia Admin')
@section('page-title', 'تعديل المستخدم: {{ $user->name }}')
@section('page-description', 'تعديل بيانات المستخدم وأدواره')

@section('page-actions')
<a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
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
                    <i class="fas fa-user-edit me-2"></i>
                    تعديل بيانات المستخدم
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-user me-2"></i>
                                الاسم الكامل <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   id="name"
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $user->name) }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-2"></i>
                                البريد الإلكتروني <span class="text-danger">*</span>
                            </label>
                            <input type="email" 
                                   name="email" 
                                   id="email"
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $user->email) }}" 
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
                                كلمة المرور الجديدة
                            </label>
                            <input type="password" 
                                   name="password" 
                                   id="password"
                                   class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="اتركه فارغاً للإبقاء على كلمة المرور الحالية">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">اتركه فارغاً إذا لم ترد تغيير كلمة المرور</small>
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
                                   placeholder="أعد إدخال كلمة المرور الجديدة">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-user-tag me-2"></i>
                            الأدوار والصلاحيات
                        </label>
                        <div class="roles-grid">
                            <div class="row">
                                @foreach($roles as $role)
                                <div class="col-md-4 mb-2">
                                    <div class="form-check role-item p-3 border rounded">
                                        <input type="checkbox" 
                                               name="roles[]" 
                                               value="{{ $role->name }}" 
                                               id="role_{{ $role->id }}"
                                               class="form-check-input"
                                               {{ $user->hasRole($role->name) ? 'checked' : '' }}>
                                        <label class="form-check-label d-block" for="role_{{ $role->id }}">
                                            @if($role->name === 'admin')
                                                <i class="fas fa-crown text-warning me-1"></i>
                                            @else
                                                <i class="fas fa-user-tag text-primary me-1"></i>
                                            @endif
                                            <strong>{{ $role->name }}</strong>
                                            <small class="d-block text-muted mt-1">
                                                {{ $role->permissions->count() }} صلاحية
                                            </small>
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @error('roles')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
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
                                   {{ $user->is_active ? 'checked' : '' }}
                                   style="width: 3em; height: 1.5em;">
                            <label class="form-check-label ms-2" for="is_active">
                                <span class="status-text">{{ $user->is_active ? 'الحساب مفعل' : 'الحساب غير مفعل' }}</span>
                            </label>
                        </div>
                        <small class="text-muted">إيقاف التفعيل سيمنع المستخدم من تسجيل الدخول</small>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>
                            إلغاء
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            حفظ التغييرات
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body text-center">
                <div class="avatar-lg bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                    <i class="fas fa-user text-white fs-1"></i>
                </div>
                <h5>{{ $user->name }}</h5>
                <p class="text-muted small">{{ $user->email }}</p>
                <hr>
                <small class="text-muted">
                    <i class="fas fa-calendar me-1"></i>
                    عضو منذ {{ $user->created_at->diffForHumans() }}
                </small>
            </div>
        </div>
        
        <div class="card mb-3">
            <div class="card-header">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    معلومات
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>تاريخ الإنشاء:</strong>
                    <span class="text-muted">{{ $user->created_at->format('Y-m-d H:i') }}</span>
                </div>
                <div class="mb-2">
                    <strong>آخر تحديث:</strong>
                    <span class="text-muted">{{ $user->updated_at->format('Y-m-d H:i') }}</span>
                </div>
                <div class="mb-2">
                    <strong>حالة التفعيل:</strong>
                    @if($user->email_verified_at)
                        <span class="badge bg-success">مفعل</span>
                    @else
                        <span class="badge bg-warning">غير مفعل</span>
                    @endif
                </div>
            </div>
        </div>
        
        @if($user->id !== auth()->id())
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h6 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    منطقة الخطر
                </h6>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-3">حذف المستخدم سيؤدي إلى إزالة جميع بياناته نهائياً.</p>
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                      onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟ هذا الإجراء لا يمكن التراجع عنه.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fas fa-trash me-2"></i>
                        حذف المستخدم نهائياً
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('styles')
<style>
    .avatar-lg {
        width: 80px;
        height: 80px;
    }
    .role-item {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .role-item:hover {
        border-color: var(--plantopia-primary) !important;
        background: #f8f9fa;
    }
    .role-item .form-check-input:checked + .form-check-label {
        color: var(--plantopia-primary);
    }
    .form-switch .form-check-input {
        cursor: pointer;
    }
    .form-switch .form-check-input:checked {
        background-color: var(--plantopia-primary);
        border-color: var(--plantopia-primary);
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
