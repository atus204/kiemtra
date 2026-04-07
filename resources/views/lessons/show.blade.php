@extends('layouts.master')

@section('page-title', 'Chi tiết bài học: ' . $lesson->title)

@section('page-actions')
<a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="btn btn-warning me-2">
    <i class="fas fa-edit"></i> Chỉnh sửa
</a>
<a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-secondary">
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
        background: linear-gradient(135deg, #11998e, #38ef7d);
        color: white;
        border-radius: 12px 12px 0 0 !important;
    }

    .content-box {
        background-color: #f8f9fc;
        border-radius: 10px;
        padding: 15px;
        line-height: 1.6;
    }

    .badge-success {
        background-color: #1cc88a !important;
    }

    .badge-secondary {
        background-color: #858796 !important;
    }

    iframe {
        border-radius: 10px;
    }

    h6 {
        font-weight: 600;
        color: #4e73df;
    }
</style>

<div class="row">

    <div class="col-md-8">

        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">📘 Thông tin bài học</h5>
            </div>

            <div class="card-body">

                <div class="row">
                    <div class="col-md-6">
                        <h6>Tiêu đề:</h6>
                        <p class="fw-bold text-primary">{{ $lesson->title }}</p>
                    </div>

                    <div class="col-md-6">
                        <h6>Thứ tự:</h6>
                        <p><span class="badge bg-primary">{{ $lesson->order }}</span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <h6>Nội dung:</h6>
                        <div class="content-box">
                            {!! nl2br(e($lesson->content)) !!}
                        </div>
                    </div>
                </div>

                @if($lesson->video_url)
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h6>🎥 Video:</h6>

                            <div class="ratio ratio-16x9">
                                <iframe src="{{ $lesson->video_url }}"
                                        title="{{ $lesson->title }}"
                                        allowfullscreen>
                                </iframe>
                            </div>

                            <p class="mt-2">
                                <a href="{{ $lesson->video_url }}" target="_blank" class="text-decoration-none">
                                    🔗 Mở video trong tab mới
                                </a>
                            </p>
                        </div>
                    </div>
                @endif

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">📚 Thuộc khóa học</h5>
            </div>

            <div class="card-body">

                <h6 class="fw-bold text-primary">{{ $course->name }}</h6>

                <p>
                    <strong>Giá:</strong>
                    <span class="text-success fw-bold">
                        ${{ number_format($course->price, 2) }}
                    </span>
                </p>

                <p>
                    <strong>Trạng thái:</strong>
                    <span class="badge {{ $course->status == 'published' ? 'badge-success' : 'badge-secondary' }}">
                        {{ $course->status }}
                    </span>
                </p>

                <a href="{{ route('courses.show', $course) }}" class="btn btn-primary btn-sm">
                    🔍 Xem khóa học
                </a>

            </div>

        </div>

    </div>

</div>

@endsection