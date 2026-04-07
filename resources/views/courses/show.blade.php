@extends('layouts.master')

@section('page-title', 'Chi tiết khóa học: ' . $course->name)

@section('page-actions')
<a href="{{ route('courses.edit', $course) }}" class="btn btn-warning me-2">
    <i class="fas fa-edit"></i> Chỉnh sửa
</a>
<a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-secondary">
    <i class="fas fa-list"></i> Quản lý bài học
</a>
@endsection

@section('content')

<style>
    .card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .card-header {
        background: linear-gradient(135deg, #43cea2, #185a9d);
        color: white;
        border-radius: 12px 12px 0 0 !important;
    }

    .table thead {
        background-color: #f1f5ff;
    }

    .table tbody tr:hover {
        background-color: #eef2ff;
        transition: 0.3s;
    }

    .badge-success {
        background-color: #1cc88a !important;
    }

    .badge-secondary {
        background-color: #858796 !important;
    }

    .btn-info {
        background-color: #36b9cc;
        border: none;
    }

    .btn-warning {
        background-color: #f6c23e;
        border: none;
    }

    .btn-secondary {
        background-color: #858796;
        border: none;
    }

    .course-image {
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .info-box h6 {
        font-weight: 600;
        color: #4e73df;
    }

    .info-box p {
        font-size: 15px;
        margin-bottom: 10px;
    }
</style>

<div class="row">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">📘 Thông tin khóa học</h5>
            </div>

            <div class="card-body info-box">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Tên khóa học:</h6>
                        <p class="fw-bold text-primary">{{ $course->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Giá:</h6>
                        <p class="fw-bold text-success">${{ number_format($course->price, 2) }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <h6>Trạng thái:</h6>
                        <p>
                            <span class="badge {{ $course->status == 'published' ? 'badge-success' : 'badge-secondary' }}">
                                {{ $course->status }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6>Slug:</h6>
                        <p class="text-muted">{{ $course->slug }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <h6>Mô tả:</h6>
                        <p>{{ $course->description ?: 'Không có mô tả' }}</p>
                    </div>
                </div>

                @if($course->image)
                    <div class="row mt-3">
                        <div class="col-md-12 text-center">
                            <h6>Hình ảnh:</h6>
                            <img src="{{ asset('storage/' . $course->image) }}"
                                 class="img-fluid course-image mt-2">
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>

    <div class="col-md-4">

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">📊 Thống kê</h5>
            </div>

            <div class="card-body">
                <p><strong>📚 Số bài học:</strong> {{ $course->lessons->count() }}</p>
                <p><strong>👨‍🎓 Số học viên:</strong> {{ $course->enrollments->count() }}</p>
                <p><strong>💰 Doanh thu:</strong>
                    <span class="text-success fw-bold">
                        ${{ number_format($course->enrollments->count() * $course->price, 2) }}
                    </span>
                </p>
            </div>
        </div>

    </div>
</div>

@if($course->lessons->count() > 0)
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">📖 Danh sách bài học</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Thứ tự</th>
                        <th>Tiêu đề</th>
                        <th>Video</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($course->lessons->sortBy('order') as $lesson)
                        <tr>
                            <td>{{ $lesson->order }}</td>
                            <td class="fw-bold">{{ $lesson->title }}</td>
                            <td>
                                @if($lesson->video_url)
                                    <a href="{{ $lesson->video_url }}" target="_blank" class="btn btn-sm btn-info">
                                        <i class="fas fa-play"></i>
                                    </a>
                                @else
                                    <span class="text-muted">Không có</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('courses.lessons.show', [$course, $lesson]) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>
@endif

@if($course->enrollments->count() > 0)
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">👥 Danh sách học viên ({{ $course->enrollments->count() }})</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>Ngày đăng ký</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($course->enrollments as $enrollment)
                        <tr>
                            <td class="fw-bold">{{ $enrollment->student->name }}</td>
                            <td>{{ $enrollment->student->email }}</td>
                            <td>{{ $enrollment->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>
@endif

@endsection