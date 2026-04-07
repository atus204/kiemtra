@extends('layouts.master')

@section('page-title', 'Chỉnh sửa khóa học')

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

    .form-control, .form-select {
        border-radius: 8px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #764ba2;
        box-shadow: 0 0 5px rgba(118,75,162,0.5);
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

    .img-preview {
        border-radius: 10px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">✨ Thông tin khóa học</h5>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('courses.update', $course) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Tên khóa học *</label>
                        <input type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               id="name"
                               name="name"
                               value="{{ old('name', $course->name) }}"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Giá *</label>
                        <input type="number"
                               step="0.01"
                               class="form-control @error('price') is-invalid @enderror"
                               id="price"
                               name="price"
                               value="{{ old('price', $course->price) }}"
                               required>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Mô tả</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description"
                                  name="description"
                                  rows="3">{{ old('description', $course->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Hình ảnh</label>
                        <input type="file"
                               class="form-control @error('image') is-invalid @enderror"
                               id="image"
                               name="image"
                               accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if($course->image)
                            <div class="mt-3 text-center">
                                <img src="{{ asset('storage/' . $course->image) }}"
                                     width="120"
                                     height="120"
                                     class="img-preview">
                                <small class="text-muted d-block mt-2">Hình ảnh hiện tại</small>
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Trạng thái *</label>
                        <select class="form-select @error('status') is-invalid @enderror"
                                id="status"
                                name="status"
                                required>
                            <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $course->status) == 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('courses.index') }}" class="btn btn-secondary px-4">
                            ⬅ Hủy
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            💾 Cập nhật khóa học
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection