@extends('layouts.app')
@section('page_title', '📚 Quản lý đăng ký môn học')
@section('content')

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-light rounded-3 shadow-sm">
        <div>
            <h3 class="mb-0 fw-bold">📚 Đăng ký môn học</h3>
            <small class="text-muted">Quản lý danh sách sinh viên đăng ký môn học</small>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
                ➕ Đăng ký
            </a>

            <a href="{{ route('courses.index') }}" class="btn btn-success">
                📘 Môn học
            </a>
        </div>
    </div>

    <!-- TABLE CARD -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Sinh viên</th>
                        <th>Môn học</th>
                        <th class="text-center">Tín chỉ</th>
                        <th class="text-center">Tổng tín chỉ</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($enrollments as $e)
                    <tr>

                        <!-- Student -->
                        <td>
                            <div class="fw-semibold">{{ $e->student->name }}</div>
                            <small class="text-muted">Student</small>
                        </td>

                        <!-- Course -->
                        <td>
                            <div class="fw-semibold">{{ $e->course->name }}</div>
                            <small class="text-muted">Course</small>
                        </td>

                        <!-- Credits -->
                        <td class="text-center">
                            <span class="badge bg-info text-dark px-3 py-2">
                                {{ $e->course->credits }} TC
                            </span>
                        </td>

                        <!-- Total credits -->
                        <td class="text-center">
                            <div class="fw-bold">
                                {{ $e->student->totalCredits() }} TC
                            </div>

                            @if($e->student->totalCredits() >= 18)
                                <span class="badge bg-danger mt-1">
                                    ⚠ Đủ 18 tín chỉ
                                </span>
                            @else
                                <span class="badge bg-success mt-1">
                                    OK
                                </span>
                            @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

    <!-- PAGINATION -->
    <div class="mt-3 d-flex justify-content-end">
        {{ $enrollments->links() }}
    </div>

</div>

@endsection