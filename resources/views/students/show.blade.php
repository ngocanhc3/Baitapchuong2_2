@extends('layouts.app')
@section('page_title', '👨‍🎓 Thông tin sinh viên')
@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            <h4>👨‍🎓 Thông tin sinh viên</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>ID:</strong> {{ $student->id }}</p>
                    <p><strong>Họ và Tên:</strong> {{ $student->name }}</p>
                    <p><strong>Ngành:</strong> {{ $student->major }}</p>
                    <p><strong>Email:</strong> {{ $student->email }}</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning me-2">✏️ Sửa</a>
                    <a href="{{ route('students.index') }}" class="btn btn-secondary">↩️ Quay về</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection