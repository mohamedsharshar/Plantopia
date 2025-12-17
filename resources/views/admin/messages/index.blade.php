@extends('admin.layout')

@section('title', 'الرسائل - Plantopia Admin')
@section('page-title', 'إدارة الرسائل')
@section('page-description', 'عرض وإدارة رسائل التواصل من الزوار')

@section('page-actions')
@if($unreadCount > 0)
<form action="{{ route('admin.messages.mark-all-read') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-success">
        <i class="fas fa-check-double me-2"></i>
        تحديد الكل كمقروء ({{ $unreadCount }})
    </button>
</form>
@endif
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-envelope me-2"></i>
            جميع الرسائل
        </h5>
        <span class="badge bg-warning">{{ $unreadCount }} غير مقروءة</span>
    </div>
    <div class="card-body">
        @if($messages->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 15%">الاسم</th>
                        <th style="width: 20%">البريد</th>
                        <th style="width: 15%">الموضوع</th>
                        <th style="width: 20%">الرسالة</th>
                        <th style="width: 10%">التاريخ</th>
                        <th style="width: 15%">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $message)
                    <tr class="{{ !$message->is_read ? 'table-warning' : '' }}">
                        <td>
                            @if(!$message->is_read)
                            <span class="badge bg-danger">جديد</span>
                            @else
                            {{ $message->id }}
                            @endif
                        </td>
                        <td>
                            <strong>{{ $message->name }}</strong>
                        </td>
                        <td>
                            <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                        </td>
                        <td>{{ $message->subject }}</td>
                        <td>{{ Str::limit($message->message, 50) }}</td>
                        <td>
                            <small>{{ $message->created_at->diffForHumans() }}</small>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.messages.show', $message) }}" 
                                   class="btn btn-sm btn-outline-primary" title="عرض">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(!$message->is_read)
                                <form action="{{ route('admin.messages.mark-read', $message) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="تحديد كمقروء">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                @else
                                <form action="{{ route('admin.messages.mark-unread', $message) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="تحديد كغير مقروء">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('هل أنت متأكد من حذف هذه الرسالة؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $messages->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <div style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;">📭</div>
            <h5>لا توجد رسائل</h5>
            <p class="text-muted">لم تصلك أي رسائل من الزوار بعد</p>
        </div>
        @endif
    </div>
</div>
@endsection
