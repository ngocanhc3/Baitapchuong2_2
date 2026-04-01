<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Quản Lý</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(145deg, #f8fafc 0%, #e4e8ed 100%);
            min-height: 100vh;
        }

        .navbar-nav .nav-link.active {
            font-weight: bold;
            color: #ffc107 !important;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 20px;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,.08);
        }

        .table-hover tbody tr:hover {
            background-color: #fffde7;
        }

        .btn {
            transition: transform .12s ease, box-shadow .12s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand" href="{{ route('home') }}">
            🏠 Hệ Thống Quản Lý
        </a>

        <!-- MENU -->
        <div class="navbar-nav ms-auto">

            <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}"
               href="{{ route('students.index') }}">
                👨‍🎓 Sinh Viên
            </a>

            <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
               href="{{ route('products.index') }}">
                📦 Sản Phẩm
            </a>

            <a class="nav-link {{ request()->routeIs('enrollments.*') ? 'active' : '' }}"
               href="{{ route('enrollments.index') }}">
                📚 Đăng Ký
            </a>

            <!-- 🔥 THÊM BÀI 4 -->
            <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}"
               href="{{ route('orders.index') }}">
                🧾 Đơn Hàng
            </a>
            <a class="nav-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}"
   href="{{ route('appointments.index') }}">
    📅 Đặt Lịch
</a>

        </div>
    </div>
</nav>

<!-- TITLE -->
<div class="bg-light py-3 border-bottom">
    <div class="container">
        <h4 class="mb-0 fw-bold text-primary">
            @yield('page_title', '🏠 Trang chủ')
        </h4>
    </div>
</div>

<!-- CONTENT -->
<div class="container mt-4">

    {{-- SUCCESS --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ERROR --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>