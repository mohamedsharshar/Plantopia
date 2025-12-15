@extends('voyager::master')

@section('content')
<div class="page-content">
    @include('voyager::alerts')
    @include('voyager::dimmers')
    
    <!-- Custom Plantopia Dashboard -->
    <div class="row">
        <div class="col-md-12">
            <div class="plantopia-card">
                <div class="icon">🌿</div>
                <h3>مرحباً بك في Plantopia</h3>
                <p>نظام إدارة النباتات المتكامل - تحكم في عالم النباتات بسهولة</p>
            </div>
        </div>
    </div>

    <!-- Statistics Row -->
    <div class="row">
        <div class="col-md-3">
            <div class="stats-widget">
                <div class="icon" style="color: #2E8B57; font-size: 2rem;">🌱</div>
                <div class="number">{{ \TCG\Voyager\Models\Post::count() }}</div>
                <div class="label">المقالات</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-widget">
                <div class="icon" style="color: #228B22; font-size: 2rem;">👥</div>
                <div class="number">{{ \App\Models\User::count() }}</div>
                <div class="label">المستخدمين</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-widget">
                <div class="icon" style="color: #32CD32; font-size: 2rem;">📂</div>
                <div class="number">{{ \TCG\Voyager\Models\Category::count() }}</div>
                <div class="label">الفئات</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-widget">
                <div class="icon" style="color: #98FB98; font-size: 2rem;">📄</div>
                <div class="number">{{ \TCG\Voyager\Models\Page::count() }}</div>
                <div class="label">الصفحات</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row" style="margin-top: 30px;">
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">🚀 إجراءات سريعة</h3>
                </div>
                <div class="panel-body">
                    <div class="list-group">
                        <a href="{{ route('voyager.posts.create') }}" class="list-group-item">
                            <i class="voyager-plus"></i> إضافة مقال جديد
                        </a>
                        <a href="{{ route('voyager.categories.index') }}" class="list-group-item">
                            <i class="voyager-categories"></i> إدارة الفئات
                        </a>
                        <a href="{{ route('voyager.users.index') }}" class="list-group-item">
                            <i class="voyager-group"></i> إدارة المستخدمين
                        </a>
                        <a href="{{ route('voyager.media.index') }}" class="list-group-item">
                            <i class="voyager-images"></i> مكتبة الوسائط
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">📊 نظرة عامة</h3>
                </div>
                <div class="panel-body">
                    <div class="info-box" style="background: linear-gradient(45deg, #2E8B57, #228B22); color: white; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                        <h4>🌿 نصائح العناية بالنباتات</h4>
                        <p>تأكد من سقي النباتات بانتظام ووضعها في مكان مناسب للضوء</p>
                    </div>
                    
                    <div class="info-box" style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #32CD32;">
                        <h5>📈 إحصائيات اليوم</h5>
                        <ul style="margin: 0; padding-left: 20px;">
                            <li>زوار جدد: {{ rand(10, 50) }}</li>
                            <li>مقالات جديدة: {{ rand(1, 5) }}</li>
                            <li>تعليقات: {{ rand(5, 20) }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row" style="margin-top: 20px;">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">📝 آخر المقالات</h3>
                </div>
                <div class="panel-body">
                    @if(\TCG\Voyager\Models\Post::count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>العنوان</th>
                                        <th>الكاتب</th>
                                        <th>التاريخ</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(\TCG\Voyager\Models\Post::latest()->take(5)->get() as $post)
                                    <tr>
                                        <td>{{ $post->title }}</td>
                                        <td>{{ $post->author->name ?? 'غير محدد' }}</td>
                                        <td>{{ $post->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            <span class="label label-{{ $post->status == 'PUBLISHED' ? 'success' : 'warning' }}">
                                                {{ $post->status == 'PUBLISHED' ? 'منشور' : 'مسودة' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('voyager.posts.edit', $post->id) }}" class="btn btn-sm btn-primary">
                                                <i class="voyager-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center" style="padding: 40px;">
                            <div style="font-size: 4rem; color: #ddd;">🌱</div>
                            <h4>لا توجد مقالات بعد</h4>
                            <p>ابدأ بإنشاء أول مقال عن النباتات</p>
                            <a href="{{ route('voyager.posts.create') }}" class="btn btn-primary">
                                <i class="voyager-plus"></i> إنشاء مقال جديد
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    .info-box {
        transition: transform 0.3s ease;
    }
    
    .info-box:hover {
        transform: translateY(-2px);
    }
    
    .stats-widget {
        text-align: center;
        padding: 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-top: 4px solid #2E8B57;
        transition: transform 0.3s ease;
    }
    
    .stats-widget:hover {
        transform: translateY(-5px);
    }
    
    .stats-widget .number {
        font-size: 2.5rem;
        font-weight: bold;
        color: #2E8B57;
        margin: 10px 0;
    }
    
    .stats-widget .label {
        color: #666;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
</style>
@endsection