@extends('layouts.app')
@section('page_title', '✏️ Cập nhật môn học')
@section('content')

<div class="container py-4">

    <div class="card shadow border-0">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">✏️ Chỉnh sửa môn học</h4>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('courses.update', $course->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Tên môn học</label>
                    <input type="text" name="name" value="{{ $course->name }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Số tín chỉ</label>
                    <input type="number" name="credits" value="{{ $course->credits }}" class="form-control">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-dark">Quay lại</a>
                    <button class="btn btn-primary px-4">Cập nhật</button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection