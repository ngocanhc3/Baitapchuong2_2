@extends('layouts.app')
@section('page_title', '📚 Thêm môn học mới')
@section('content')

<div class="container py-4">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-gradient bg-primary text-white">
            <h4 class="mb-0">➕ Tạo môn học mới</h4>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('courses.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Tên môn học</label>
                    <input type="text" name="name" class="form-control" placeholder="VD: Lập trình web">
                </div>

                <div class="mb-3">
                    <label class="form-label">Số tín chỉ</label>
                    <input type="number" name="credits" class="form-control" placeholder="VD: 3">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary">Hủy</a>
                    <button class="btn btn-success px-4">Lưu môn học</button>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection