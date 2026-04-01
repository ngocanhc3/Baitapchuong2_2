@extends('layouts.app')
@section('page_title', '📋 Quản lý lịch hẹn')
@section('content')

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-light rounded shadow-sm">

        <div>
            <h3 class="mb-0 fw-bold">📋 Lịch hẹn</h3>
            <small class="text-muted">Quản lý toàn bộ lịch đặt của khách hàng</small>
        </div>

        <a href="{{ route('appointments.create') }}" class="btn btn-primary">
            ➕ Đặt lịch mới
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">

        @forelse($appointments as $a)

        <div class="col-md-4 mb-3">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <h5 class="fw-bold">👤 {{ $a->customer->name }}</h5>

                    <p class="mb-2">
                        <span class="badge bg-dark">
                            📅 {{ $a->date }}
                        </span>
                    </p>

                    <p>
                        <span class="badge bg-info text-dark">
                            ⏰ {{ $a->time }}
                        </span>
                    </p>

                    <div class="mt-3">

                        <span class="badge bg-success">
                            ✔ Đã đặt lịch
                        </span>

                    </div>

                    <hr>

                    <form action="{{ route('appointments.destroy', $a->id) }}"
                          method="POST"
                          onsubmit="return confirm('Bạn muốn hủy lịch này?')">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm w-100">
                            ❌ Hủy lịch
                        </button>

                    </form>

                </div>

            </div>

        </div>

        @empty

        <div class="text-center text-muted py-5">
            <h5>Chưa có lịch hẹn nào</h5>
        </div>

        @endforelse

    </div>

</div>

@endsection