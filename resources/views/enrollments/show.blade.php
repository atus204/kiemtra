@extends('layouts.master')

@section('page-title', 'Chi tiết đăng ký')

@section('page-actions')
<a href="{{ route('enrollments.index') }}" class="btn btn-secondary">
    <i class="fas fa-arrow-left"></i> Quay lại danh sách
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
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 12px 12px 0 0 !important;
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

    .list-group-item {
        border-radius: 10px;
        margin-bottom: 10px;
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .list-group-item:hover {
        background-color: #f1f5ff;
        transition: 0.3s;
    }

    h6 {
        font-weight: 600;
        color: #4e73df;
    }
</style>

<div class="row">

    <div class="col-md-6">
        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">👤 Thông tin học viên</h5>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Tên:</h6>
                        <p class="fw-bold text-primary">{{ $enrollment->student->name }}</p>
                    </div>

                    <div class="col-md-6">
                        <h6>Email:</h6>
                        <p>{{ $enrollment->student->email }}</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <h6>Ngày đăng ký:</h6>
                        <p>{{ $enrollment->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="col-md-6">
        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">📘 Thông tin khóa học</h5>
            </div>

            <div class="card-body">

                <div class="row">
                    <div class="col-md-12">
                        <h6>Tên khóa học:</h6>
                        <p>
                            <a href="{{ route('courses.show', $enrollment->course) }}" class="fw-bold text-decoration-none">
                                {{ $enrollment->course->name }}
                            </a>
                        </p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <h6>Giá:</h6>
                        <p class="fw-bold text-success">
                            ${{ number_format($enrollment->course->price, 2) }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <h6>Trạng thái:</h6>
                        <p>
                            <span class="badge {{ $enrollment->course->status == 'published' ? 'badge-success' : 'badge-secondary' }}">
                                {{ $enrollment->course->status }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <h6>Mô tả:</h6>
                        <p>{{ $enrollment->course->description ?: 'Không có mô tả' }}</p>
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>

@if($enrollment->course->lessons->count() > 0)
<div class="card mt-4">

    <div class="card-header">
        <h5 class="mb-0">📚 Nội dung khóa học ({{ $enrollment->course->lessons->count() }} bài học)</h5>
    </div>

    <div class="card-body">
        <div class="list-group">

            @foreach($enrollment->course->lessons->sortBy('order') as $lesson)
                <div class="list-group-item">

                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1">
                            {{ $lesson->order }}. {{ $lesson->title }}
                        </h6>

                        @if($lesson->video_url)
                            <a href="{{ $lesson->video_url }}" target="_blank" class="btn btn-sm btn-info">
                                <i class="fas fa-play"></i>
                            </a>
                        @endif
                    </div>

                    <p class="mb-1 text-muted">
                        {{ Str::limit($lesson->content, 100) }}
                    </p>

                </div>
            @endforeach

        </div>
    </div>

</div>
@endif

@endsection