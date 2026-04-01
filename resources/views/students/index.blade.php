@extends('layouts.app')
@section('page_title', '👨‍🎓 Bài 1: Quản lý sinh viên')

@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>📋 Danh sách Sinh viên</h4>
        </div>
        <div class="card-body">
            <a href="{{ route('students.create') }}" class="btn btn-success mb-3">
                + Thêm Sinh Viên Mới
            </a>

            <!-- Tìm kiếm -->
            <form method="GET" class="mb-4">
                <div class="input-group w-50">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Tìm theo tên sinh viên..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-info" type="submit">Tìm</button>
                </div>
            </form>

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="6%">ID</th>
                        <th>Họ và Tên</th>
                        <th>Ngành Học</th>
                        <th>Email</th>
                        <th width="18%">Hành Động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->major }}</td>
                        <td>{{ $student->email }}</td>
                        <td>
                            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info me-1">
                                <i class="fa-solid fa-eye"></i> Xem
                            </a>
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning me-1">
                                <i class="fa-solid fa-pen"></i> Sửa
                            </a>

                            <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa sinh viên này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fa-solid fa-trash"></i> Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Chưa có sinh viên nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $students->links() }}
        </div>
    </div>
</div>
@endsection