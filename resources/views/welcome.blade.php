@extends('layouts.app')

@section('content')
<div class="container mt-5 text-center">
    <h1 class="display-4 fw-bold">🚀 Hệ Thống Quản Lý</h1>
    <p class="lead mb-5">Chọn chức năng bạn muốn sử dụng</p>

    <div class="row justify-content-center">

        <!-- Sinh viên -->
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow border-0">
                <div class="card-body">
                    <h4>👨‍🎓 Sinh Viên</h4>
                    <a href="{{ route('students.index') }}" class="btn btn-primary w-100">Truy cập</a>
                </div>
            </div>
        </div>

        <!-- Sản phẩm -->
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow border-0">
                <div class="card-body">
                    <h4>📦 Sản Phẩm</h4>
                    <a href="{{ route('products.index') }}" class="btn btn-success w-100">Truy cập</a>
                </div>
            </div>
        </div>

        <!-- Đăng ký -->
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow border-0">
                <div class="card-body">
                    <h4>📚 Đăng Ký</h4>
                    <a href="{{ route('enrollments.index') }}" class="btn btn-warning w-100">Truy cập</a>
                </div>
            </div>
        </div>

        <!-- Đơn hàng -->
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow border-0">
                <div class="card-body">
                    <h4>🧾 Đơn Hàng</h4>
                    <a href="{{ route('orders.index') }}" class="btn btn-danger w-100">Truy cập</a>
                </div>
            </div>
        </div>

        <!-- ⭐ BÀI 5: APPOINTMENT -->
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow border-0">
                <div class="card-body">
                    <h4>📅 Đặt Lịch</h4>
                    <a href="{{ route('appointments.index') }}" class="btn btn-dark w-100">
                        Truy cập
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection