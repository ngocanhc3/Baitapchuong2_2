@extends('layouts.app')
@section('page_title', '👨‍🎓 Bài 1: Chỉnh sửa sinh viên')
@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <h4>✏️ Chỉnh sửa Sinh Viên</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Họ và Tên</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $student->name) }}" required>
                    @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ngành Học</label>
                    <input type="text" name="major" class="form-control" value="{{ old('major', $student->major) }}" required>
                    @error('major')<span class="text-danger">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $student->email) }}" required>
                    @error('email')<span class="text-danger">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="btn btn-primary">Cập nhật</button>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Trở về</a>
            </form>
        </div>
    </div>
</div>
@endsection