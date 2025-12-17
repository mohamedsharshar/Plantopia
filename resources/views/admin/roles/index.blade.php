@extends('admin.layout')

@section('title', 'إدارة الأدوار - Plantopia Admin')
@section('page-title', 'إدارة الأدوار والصلاحيات')
@section('page-description', 'إدارة أدوار المستخدمين وصلاحياتهم في النظام')

@section('page-actions')
<a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
    <i class="fas fa-plus me-2"></i>
    إضافة دور جديد
</a>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-user-shield me-2"></i>
            قائمة الأدوار
        </h5>
        <span class="badge bg-light text-dark">{{ $roles->total() }} دور</span>
    </div>
    <div class="card-body">
        @if($roles->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم الدور</th>
                            <th>الصلاحيات</th>
                            <th>عدد المستخدمين</th>
                            <th>تاريخ الإنشاء</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="role-icon me-2">
                                        @if($role->name === 'admin')
                                            <i class="fas fa-crown text-warning"></i>
                                        @else
                                            <i class="fas fa-user-tag text-primary"></i>
                                        @endif
                                    </div>
                                    <strong>{{ $role->name }}</strong>
                                </div>
                            </td>
                            <td>
                                @if($role->permissions->count() > 0)
                                    @foreach($role->permissions->take(3) as $permission)
                                        <span class="badge bg-info me-1">{{ $permission->name }}</span>
                                    @endforeach
                                    @if($role->permissions->count() > 3)
                                        <span class="badge bg-secondary">+{{ $role->permissions->count() - 3 }}</span>
                                    @endif
                                @else
                                    <span class="text-muted">لا توجد صلاحيات</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-success">{{ $role->users->count() }}</span>
                            </td>
                            <td>{{ $role->created_at->format('Y-m-d') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.roles.show', $role) }}" 
                                       class="btn btn-sm btn-outline-primary" title="عرض">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.roles.edit', $role) }}" 
                                       class="btn btn-sm btn-outline-success" title="تعديل">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($role->name !== 'admin')
                                    <form action="{{ route('admin.roles.destroy', $role) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا الدور؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $roles->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <div style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;">🛡️</div>
                <h4>لا توجد أدوار بعد</h4>
                <p class="text-muted">ابدأ بإنشاء أول دور للنظام</p>
                <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    إضافة دور جديد
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
