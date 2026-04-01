@extends('layouts.app')

@section('content')

<div class="container">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">📚 Đăng ký môn học</h4>
        </div>

        <div class="card-body">

            {{-- Hiển thị lỗi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>⚠️ {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Hiển thị lỗi logic --}}
            @if(session('error'))
                <div class="alert alert-warning">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('enrollments.store') }}">
                @csrf

                {{-- Sinh viên --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">👨‍🎓 Chọn sinh viên</label>
                    <select name="student_id" class="form-select">
                        <option value="">-- Chọn sinh viên --</option>
                        @foreach($students as $s)
                            <option value="{{ $s->id }}">
                                {{ $s->name }} ({{ $s->major }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Môn học --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">📘 Chọn môn học</label>
                    <div id="credit-info" class="mt-2 text-primary fw-bold"></div>
                    <select name="course_id" class="form-select">
                        <option value="">-- Chọn môn học --</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}">
                                {{ $c->name }} ({{ $c->credits }} tín chỉ)
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Nút --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">
                        ← Quay lại
                    </a>

                    <button type="submit" class="btn btn-success">
                        ✅ Đăng ký
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
<script>
document.querySelector('[name="course_id"]').addEventListener('change', function() {
    let selected = this.options[this.selectedIndex].text;
    document.getElementById('credit-info').innerText = "📊 " + selected;
});
</script>

@endsection