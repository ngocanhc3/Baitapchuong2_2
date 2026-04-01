@extends('layouts.app')

@section('content')

<style>
    body {
        background: #f5f7fb;
        font-family: 'Segoe UI', sans-serif;
    }

    .title {
        font-weight: 800;
        color: #1f2937;
        letter-spacing: 0.5px;
    }

    .subtitle {
        color: #6b7280;
    }

    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 22px;
        margin-top: 40px;
    }

    .tile {
        background: white;
        border-radius: 18px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.06);
        transition: 0.25s ease;
        border: 1px solid #eef0f5;
    }

    .tile:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.10);
    }

    .icon {
        font-size: 42px;
        margin-bottom: 10px;
    }

    .tile h3 {
        color: #111827;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .btn-go {
        display: inline-block;
        padding: 8px 18px;
        border-radius: 999px;
        text-decoration: none;
        color: white;
        font-size: 14px;
        background: linear-gradient(135deg, #4f46e5, #3b82f6);
        transition: 0.2s;
    }

    .btn-go:hover {
        opacity: 0.9;
        transform: scale(1.05);
    }

</style>

<div class="container mt-5 text-center">

    <h1 class="title">🚀 Hệ Thống Quản Lý</h1>
    <p class="subtitle">Chọn chức năng bạn muốn sử dụng</p>

    <div class="grid">

        <div class="tile">
            <div class="icon">🎓</div>
            <h3>Sinh Viên</h3>
            <a class="btn-go" href="{{ route('students.index') }}">Truy cập</a>
        </div>

        <div class="tile">
            <div class="icon">📦</div>
            <h3>Sản Phẩm</h3>
            <a class="btn-go" href="{{ route('products.index') }}">Truy cập</a>
        </div>

        <div class="tile">
            <div class="icon">📚</div>
            <h3>Đăng Ký Môn</h3>
            <a class="btn-go" href="{{ route('enrollments.index') }}">Truy cập</a>
        </div>

        <div class="tile">
            <div class="icon">🧾</div>
            <h3>Đơn Hàng</h3>
            <a class="btn-go" href="{{ route('orders.index') }}">Truy cập</a>
        </div>

        <div class="tile">
            <div class="icon">📅</div>
            <h3>Đặt Lịch</h3>
            <a class="btn-go" href="{{ route('appointments.index') }}">Truy cập</a>
        </div>

    </div>
</div>

@endsection