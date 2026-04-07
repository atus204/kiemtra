@extends('layouts.master')

@section('page-title', 'Đăng ký khóa học')

@section('content')

<style>
    .card {
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .card-header {
        background: linear-gradient(135deg, #ff7e5f, #feb47b);
        color: white;
        border-radius: 12px 12px 0 0 !important;
    }

    .form-control, .form-select {
        border-radius: 8px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #ff7e5f;
        box-shadow: 0 0 6px rgba(255,126,95,0.4);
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
    <div class="col-md-6">
        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">📝 Thông tin đăng ký</h5>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('enrollments.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="course_id" class="form-label">Chọn khóa học *</label>
                        <select class="form-select @error('course_id') is-invalid @enderror"
                                id="course_id"
                                name="course_id"
                                required>
                            <option value="">-- Chọn khóa học --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }} - ${{ number_format($course->price, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('course_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Tên học viên *</label>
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
                        <label for="email" class="form-label">Email *</label>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('enrollments.index') }}" class="btn btn-secondary px-4">
                            ⬅ Hủy
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            🎓 Đăng ký
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection