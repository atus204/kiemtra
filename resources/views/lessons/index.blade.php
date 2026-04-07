@extends('layouts.master')

@section('page-title', 'Bài học của khóa học: ' . $course->name)

@section('page-actions')
<a href="{{ route('courses.lessons.create', $course) }}" class="btn btn-primary me-2">
    <i class="fas fa-plus"></i> Thêm bài học
</a>
<a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">
    <i class="fas fa-arrow-left"></i> Quay lại khóa học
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
        background: linear-gradient(135deg, #00c6ff, #0072ff);
        color: white;
        border-radius: 12px 12px 0 0 !important;
    }

    .table thead {
        background-color: #f8f9fc;
    }

    .table tbody tr:hover {
        background-color: #f1f5ff;
        transition: 0.3s;
    }

    .btn-info {
        background-color: #36b9cc;
        border: none;
    }

    .btn-warning {
        background-color: #f6c23e;
        border: none;
    }

    .btn-danger {
        background-color: #e74a3b;
        border: none;
    }

    .badge-order {
        background: linear-gradient(45deg, #4e73df, #224abe);
        color: white;
        padding: 5px 10px;
        border-radius: 20px;
    }
</style>

<div class="card">

    <div class="card-header">
        <h5 class="mb-0">📚 Danh sách bài học</h5>
    </div>

    <div class="card-body">

        @if($lessons->count() > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Thứ tự</th>
                            <th>Tiêu đề</th>
                            <th>Nội dung</th>
                            <th>Video</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($lessons as $lesson)
                            <tr>

                                <td>
    <!-- Xem -->
    <a href="{{ route('lessons.show', $lesson->id) }}" class="btn btn-sm btn-info">
        <i class="fas fa-eye"></i>
    </a>

    <!-- Sửa -->
    <a href="{{ route('lessons.edit', $lesson->id) }}" class="btn btn-sm btn-warning">
        <i class="fas fa-edit"></i>
    </a>

    <!-- Xóa -->
    <form method="POST" action="{{ route('lessons.destroy', $lesson->id) }}" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="btn btn-sm btn-danger"
                onclick="return confirm('Bạn có chắc chắn muốn xóa bài học này?')">
            <i class="fas fa-trash"></i>
        </button>
    </form>
</td>


                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else

            <div class="text-center py-5">
                <p class="text-muted mb-3">
                    🚫 Chưa có bài học nào trong khóa học này.
                </p>

                <a href="{{ route('courses.lessons.create', $course) }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Thêm bài học đầu tiên
                </a>
            </div>

        @endif

    </div>

</div>

@endsection