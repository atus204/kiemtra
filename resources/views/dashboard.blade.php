@extends('layouts.master')

@section('page-title', 'Dashboard')

@section('content')

<style>
    .card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .stat-card {
        color: white;
        border-radius: 15px;
    }

    .bg-gradient-primary {
        background: linear-gradient(45deg, #4e73df, #224abe);
    }

    .bg-gradient-success {
        background: linear-gradient(45deg, #1cc88a, #13855c);
    }

    .bg-gradient-info {
        background: linear-gradient(45deg, #36b9cc, #258391);
    }

    .bg-gradient-warning {
        background: linear-gradient(45deg, #f6c23e, #dda20a);
    }

    .card-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 15px 15px 0 0 !important;
    }

    .list-group-item {
        border: none;
        border-bottom: 1px solid #eee;
    }

    .list-group-item:hover {
        background-color: #f1f5ff;
        transition: 0.3s;
    }
</style>

<div class="row">

    <div class="col-md-3">
        <div class="card stat-card bg-gradient-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-book"></i> Tổng khóa học
                </h5>
                <h2 class="card-text fw-bold">{{ $totalCourses }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card bg-gradient-success mb-3">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-users"></i> Tổng học viên
                </h5>
                <h2 class="card-text fw-bold">{{ $totalStudents }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card bg-gradient-info mb-3">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-user-graduate"></i> Tổng đăng ký
                </h5>
                <h2 class="card-text fw-bold">{{ $totalEnrollments }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card bg-gradient-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-dollar-sign"></i> Tổng doanh thu
                </h5>
                <h2 class="card-text fw-bold">
                    ${{ number_format($totalRevenue, 2) }}
                </h2>
            </div>
        </div>
    </div>

</div>

<div class="row mt-3">

    <div class="col-md-6">
        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">🔥 Khóa học phổ biến nhất</h5>
            </div>

            <div class="card-body">
                @if($mostPopularCourse)
                    <h6 class="fw-bold text-primary">
                        {{ $mostPopularCourse->name }}
                    </h6>
                    <p class="text-muted">
                        👨‍🎓 {{ $mostPopularCourse->enrollments_count }} học viên
                    </p>
                @else
                    <p class="text-muted">Chưa có khóa học nào.</p>
                @endif
            </div>

        </div>
    </div>

    <div class="col-md-6">
        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">🆕 5 khóa học mới nhất</h5>
            </div>

            <div class="card-body">
                @if($recentCourses->count() > 0)

                    <ul class="list-group list-group-flush">
                        @foreach($recentCourses as $course)
                            <li class="list-group-item d-flex justify-content-between align-items-center">

                                <span class="fw-bold">
                                    {{ $course->name }}
                                </span>

                                <span class="badge {{ $course->status == 'published' ? 'bg-success' : 'bg-secondary' }} rounded-pill">
                                    {{ $course->status }}
                                </span>

                            </li>
                        @endforeach
                    </ul>

                @else
                    <p class="text-muted">Chưa có khóa học nào.</p>
                @endif
            </div>

        </div>
    </div>

</div>

@endsection