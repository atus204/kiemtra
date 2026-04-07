@extends('layouts.master')

@section('page-title', 'Thêm khóa học mới')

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

    .form-control, .form-select {
        border-radius: 8px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #0072ff;
        box-shadow: 0 0 6px rgba(0,114,255,0.4);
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
        display: none;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">🚀 Thêm khóa học mới</h5>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('courses.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Tên khóa học *</label>
                        <input type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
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
                               value="{{ old('price') }}"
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
                                  rows="3">{{ old('description') }}</textarea>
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
                               accept="image/*"
                               onchange="previewImage(event)">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="mt-3 text-center">
                            <img id="preview" class="img-preview" width="120" height="120">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Trạng thái *</label>
                        <select class="form-select @error('status') is-invalid @enderror"
                                id="status"
                                name="status"
                                required>
                            <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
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
                            ➕ Tạo khóa học
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('preview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }

        reader.readAsDataURL(input.files[0]);
    }
}
</script>

@endsection