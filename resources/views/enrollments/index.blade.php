@extends('layouts.master')

@section('page-title', 'Danh sách đăng ký')

@section('page-actions')
<a href="{{ route('enrollments.create') }}" class="btn btn-gradient">
    <i class="fas fa-plus"></i> Đăng ký mới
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
        background: linear-gradient(135deg, #ff9966, #ff5e62);
        color: white;
        border-radius: 12px 12px 0 0 !important;
    }

    .btn-gradient {
        background: linear-gradient(45deg, #36d1dc, #5b86e5);
        color: white;
        border: none;
    }

    .btn-gradient:hover {
        opacity: 0.9;
    }

    .table thead {
        background-color: #f8f9fc;
    }

    .table tbody tr:hover {
        background-color: #eef2ff;
        transition: 0.3s;
    }

    .btn-info {
        background-color: #36b9cc;
        border: none;
    }

    .btn-danger {
        background-color: #e74a3b;
        border: none;
    }

    .alert {
        border-radius: 10px;
    }
</style>

@if(isset($course))
<div class="alert alert-info shadow-sm">
    <strong>📘 Khóa học:</strong> {{ $course->name }}
    <a href="{{ route('enrollments.index') }}" class="btn btn-sm btn-outline-primary float-end">
        Xem tất cả đăng ký
    </a>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">🎓 Danh sách học viên đã đăng ký</h5>
    </div>

    <div class="card-body">
        @if($enrollments->count() > 0)

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Tên học viên</th>
                            <th>Email</th>
                            @if(!isset($course))
                                <th>Khóa học</th>
                            @endif
                            <th>Ngày đăng ký</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($enrollments as $enrollment)
                            <tr>
                                <td class="fw-bold text-primary">
                                    {{ $enrollment->student->name }}
                                </td>

                                <td>{{ $enrollment->student->email }}</td>

                                @if(!isset($course))
                                    <td>
                                        <a href="{{ route('courses.show', $enrollment->course) }}" class="fw-bold text-decoration-none">
                                            {{ $enrollment->course->name }}
                                        </a>
                                    </td>
                                @endif

                                <td>
                                    {{ $enrollment->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    <a href="{{ route('enrollments.show', $enrollment) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <form method="POST" action="{{ route('enrollments.destroy', $enrollment) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Bạn có chắc chắn muốn hủy đăng ký này?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            @if(!isset($course))
                {{ $enrollments->links() }}
            @endif

        @else

            <div class="text-center py-4">
                <p class="text-muted">
                    @if(isset($course))
                        Chưa có học viên nào đăng ký khóa học này.
                    @else
                        Chưa có đăng ký nào.
                    @endif
                </p>

                <a href="{{ route('enrollments.create') }}" class="btn btn-gradient">
                    <i class="fas fa-plus"></i> Đăng ký học viên đầu tiên
                </a>
            </div>

        @endif
    </div>
</div>

@endsection