@extends('admin.layout')

@section('title', 'المشتركين - Plantopia Admin')
@section('page-title', 'المشتركين في النشرة البريدية')
@section('page-description', 'إدارة قائمة المشتركين في النشرة البريدية')

@section('page-actions')
    <a href="{{ route('admin.subscribers.export') }}" class="btn btn-primary">
        <i class="fas fa-download me-2"></i>تصدير CSV
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-envelope-open-text me-2"></i>المشتركين ({{ $subscribers->total() }})</span>
    </div>
    <div class="card-body">
        @if($subscribers->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>البريد الإلكتروني</th>
                        <th>تاريخ الاشتراك</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subscribers as $subscriber)
                    <tr>
                        <td>{{ $subscriber->id }}</td>
                        <td>
                            <a href="mailto:{{ $subscriber->email }}" class="text-decoration-none">
                                <i class="fas fa-envelope me-2 text-muted"></i>{{ $subscriber->email }}
                            </a>
                        </td>
                        <td>
                            <i class="fas fa-calendar me-2 text-muted"></i>
                            {{ $subscriber->created_at->format('Y-m-d') }}
                            <small class="text-muted">({{ $subscriber->created_at->diffForHumans() }})</small>
                        </td>
                        <td>
                            <form action="{{ route('admin.subscribers.destroy', $subscriber) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا المشترك؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            {{ $subscribers->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">لا يوجد مشتركين حتى الآن</h5>
            <p class="text-muted">سيظهر المشتركين هنا عند اشتراكهم في النشرة البريدية</p>
        </div>
        @endif
    </div>
</div>
@endsection
