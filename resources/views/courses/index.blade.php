@extends('layouts.master')

@section('page-title', 'Danh sách khóa học')

@section('page-actions')
<a href="{{ route('courses.create') }}" class="btn btn-gradient">
    <i class="fas fa-plus"></i> Thêm khóa học
</a>
@endsection

@section('content')

<style>
    .card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .card-header {
        background: linear-gradient(135deg, #4e73df, #224abe);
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

    .btn-danger {
        background-color: #e74a3b;
        border: none;
    }

    .btn-secondary {
        background-color: #858796;
        border: none;
    }
</style>

<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo tên..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="min_price" class="form-control" placeholder="Giá min" value="{{ request('min_price') }}" step="0.01">
            </div>
            <div class="col-md-2">
                <input type="number" name="max_price" class="form-control" placeholder="Giá max" value="{{ request('max_price') }}" step="0.01">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-light me-2">
                    <i class="fas fa-search"></i> Tìm kiếm
                </button>
                <a href="{{ route('courses.index') }}" class="btn btn-outline-light">
                    <i class="fas fa-times"></i> Xóa lọc
                </a>
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'name', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}">
                                Tên <i class="fas fa-sort"></i>
                            </a>
                        </th>
                        <th>Hình ảnh</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'price', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}">
                                Giá <i class="fas fa-sort"></i>
                            </a>
                        </th>
                        <th>Trạng thái</th>
                        <th>Số bài học</th>
                        <th>Số học viên</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $course)
                        <tr>
                            <td>
                                <a href="{{ route('courses.show', $course) }}" class="fw-bold text-primary">
                                    {{ $course->name }}
                                </a>
                            </td>

                            <td>
                                @if($course->image)
                                    <img src="{{ asset('storage/' . $course->image) }}"
                                         width="50" height="50"
                                         class="rounded shadow-sm">
                                @else
                                    <span class="text-muted">Không có ảnh</span>
                                @endif
                            </td>

                            <td class="fw-bold text-success">
                                ${{ number_format($course->price, 2) }}
                            </td>

                            <td>
                                <span class="badge {{ $course->status == 'published' ? 'badge-success' : 'badge-secondary' }}">
                                    {{ $course->status }}
                                </span>
                            </td>

                            <td>{{ $course->lessons->count() }}</td>
                            <td>{{ $course->enrollments->count() }}</td>

                            <td>
                                <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-sm btn-secondary">
                                    <i class="fas fa-list"></i>
                                </a>

                                <form method="POST" action="{{ route('courses.destroy', $course) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Bạn có chắc chắn muốn xóa?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Không có khóa học nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $courses->appends(request()->query())->links() }}
    </div>
</div>
@endsection