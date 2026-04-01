@extends('layouts.app')
@section('page_title', '📘 Danh sách môn học')
@section('content')

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded-3 bg-light shadow-sm">
        <div>
            <h3 class="mb-0 fw-bold">📘 Quản lý môn học</h3>
            <small class="text-muted">Danh sách tất cả môn học trong hệ thống</small>
        </div>

        <a href="{{ route('courses.create') }}" class="btn btn-primary px-4">
            ➕ Thêm môn
        </a>
    </div>

    <!-- TABLE WRAPPER -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Tên môn học</th>
                        <th class="text-center">Tín chỉ</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Hành động</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($courses as $c)
                    <tr>
                        <td class="fw-bold text-muted">#{{ $c->id }}</td>

                        <td>
                            <div class="fw-semibold">{{ $c->name }}</div>
                            <small class="text-muted">Course ID: {{ $c->id }}</small>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-info text-dark px-3 py-2">
                                {{ $c->credits }} TC
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-success px-3 py-2">
                                Đang mở
                            </span>
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">

                                <a href="{{ route('courses.edit', $c->id) }}"
                                   class="btn btn-sm btn-warning px-3">
                                    ✏️ Sửa
                                </a>

                                <form action="{{ route('courses.destroy', $c->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Xóa môn này?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger px-3">
                                        🗑 Xóa
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

    <!-- PAGINATION -->
    <div class="mt-3 d-flex justify-content-end">
        {{ $courses->links() }}
    </div>

</div>

@endsection