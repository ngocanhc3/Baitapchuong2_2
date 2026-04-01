@extends('layouts.app')
@section('page_title', '📅 Tạo lịch hẹn')
@section('content')

<div class="container py-4 d-flex justify-content-center">

    <div class="col-md-7">

        <div class="card shadow border-0">

            <div class="card-header bg-primary text-white text-center">
                <h4 class="mb-0">📅 Đặt lịch hẹn mới</h4>
            </div>

            <div class="card-body p-4">

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('appointments.store') }}">

                    @csrf

                    <!-- Customer -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">👤 Khách hàng</label>
                        <input type="text"
                               name="customer_name"
                               class="form-control form-control-lg"
                               placeholder="Nhập tên khách hàng">
                    </div>

                    <div class="row">

                        <!-- Date -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">📆 Ngày hẹn</label>
                            <input type="date"
                                   name="date"
                                   class="form-control form-control-lg"
                                   required>
                        </div>

                        <!-- Time -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">⏰ Giờ hẹn</label>
                            <input type="time"
                                   name="time"
                                   class="form-control form-control-lg"
                                   required>
                        </div>

                    </div>

                    <button type="submit"
                            class="btn btn-success w-100 py-2 fw-bold">
                        ✔ Xác nhận đặt lịch
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection