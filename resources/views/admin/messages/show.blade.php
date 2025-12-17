@extends('admin.layout')

@section('title', 'عرض الرسالة - Plantopia Admin')
@section('page-title', 'تفاصيل الرسالة')
@section('page-description', 'عرض تفاصيل رسالة من {{ $message->name }}')

@section('page-actions')
<a href="{{ route('admin.messages.index') }}" class="btn btn-secondary">
    <i class="fas fa-arrow-right me-2"></i>
    العودة للرسائل
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-envelope-open me-2"></i>
                    {{ $message->subject }}
                </h5>
                @if($message->is_read)
                <span class="badge bg-success">مقروءة</span>
                @else
                <span class="badge bg-warning">جديدة</span>
                @endif
            </div>
            <div class="card-body">
                <div class="message-content p-4 bg-light rounded mb-4" style="min-height: 200px; white-space: pre-wrap;">{{ $message->message }}</div>
                
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <a href="mailto:{{ $message->email }}?subject=رد: {{ $message->subject }}" class="btn btn-primary">
                            <i class="fas fa-reply me-2"></i>
                            الرد على الرسالة
                        </a>
                    </div>
                    <div>
                        @if($message->is_read)
                        <form action="{{ route('admin.messages.mark-unread', $message) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary">
                                <i class="fas fa-envelope me-2"></i>
                                تحديد كغير مقروءة
                            </button>
                        </form>
                        @endif
                        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('هل أنت متأكد من حذف هذه الرسالة؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-trash me-2"></i>
                                حذف الرسالة
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>
                    معلومات المرسل
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="avatar-lg bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-user fa-2x text-white"></i>
                    </div>
                    <h5 class="mb-1">{{ $message->name }}</h5>
                    <p class="text-muted mb-0">{{ $message->email }}</p>
                </div>
                
                <hr>
                
                <div class="mb-3">
                    <strong><i class="fas fa-tag me-2 text-primary"></i>الموضوع:</strong>
                    <p class="mb-0 mt-1">{{ $message->subject }}</p>
                </div>
                
                <div class="mb-3">
                    <strong><i class="fas fa-calendar me-2 text-primary"></i>تاريخ الإرسال:</strong>
                    <p class="mb-0 mt-1">{{ $message->created_at->format('Y-m-d H:i') }}</p>
                    <small class="text-muted">{{ $message->created_at->diffForHumans() }}</small>
                </div>
                
                @if($message->read_at)
                <div class="mb-3">
                    <strong><i class="fas fa-eye me-2 text-success"></i>تاريخ القراءة:</strong>
                    <p class="mb-0 mt-1">{{ $message->read_at->format('Y-m-d H:i') }}</p>
                </div>
                @endif
                
                <hr>
                
                <div class="d-grid">
                    <a href="mailto:{{ $message->email }}" class="btn btn-outline-primary mb-2">
                        <i class="fas fa-envelope me-2"></i>
                        إرسال بريد
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
