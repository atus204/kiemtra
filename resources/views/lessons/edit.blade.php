@extends('layouts.master')

@section('page-title', 'Chỉnh sửa bài học: ' . $lesson->title)

@section('content')

<style>
    .card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .card-header {
        background: linear-gradient(135deg, #ff512f, #dd2476);
        color: white;
        border-radius: 12px 12px 0 0 !important;
    }

    .form-control {
        border-radius: 8px;
    }

    .form-control:focus {
        border-color: #dd2476;
        box-shadow: 0 0 6px rgba(221,36,118,0.4);
    }

    .btn-primary {
        background: linear-gradient(45deg, #36d1dc, #5b86e5);
        border: none;
    }

    .btn-primary:hover {
        opacity: 0.9;
    }

    .btn-secondary {
        background-color: #858796;
        border: none;
    }

    .form-label {
        font-weight: 600;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">✏️ Thông tin bài học</h5>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('courses.lessons.update', [$course, $lesson]) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Tiêu đề *</label>
                        <input type="text"
                               class="form-control @error('title') is-invalid @enderror"
                               id="title"
                               name="title"
                               value="{{ old('title', $lesson->title) }}"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Nội dung</label>
                        <textarea class="form-control @error('content') is-invalid @enderror"
                                  id="content"
                                  name="content"
                                  rows="5">{{ old('content', $lesson->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="video_url" class="form-label">Video URL</label>
                        <input type="url"
                               class="form-control @error('video_url') is-invalid @enderror"
                               id="video_url"
                               name="video_url"
                               value="{{ old('video_url', $lesson->video_url) }}"
                               placeholder="https://example.com/video">
                        @error('video_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="order" class="form-label">Thứ tự</label>
                        <input type="number"
                               class="form-control @error('order') is-invalid @enderror"
                               id="order"
                               name="order"
                               value="{{ old('order', $lesson->order) }}"
                               min="0">
                        @error('order')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-secondary px-4">
                            ⬅ Hủy
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            💾 Cập nhật bài học
                        </button>
                    </div>

                </form>
            </div>

        </div>

    </div>
</div>

@endsection