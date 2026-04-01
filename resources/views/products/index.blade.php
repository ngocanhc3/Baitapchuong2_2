@extends('layouts.app')
@section('page_title', '📦 Bài 2: Quản lý sản phẩm')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4">📦 Quản Lý Kho - Sản Phẩm</h2>

    <a href="{{ route('products.create') }}" class="btn btn-success mb-3">
        + Thêm Sản Phẩm Mới
    </a>

    <!-- Tìm kiếm -->
    <form method="GET" class="mb-4">
        <div class="input-group w-50">
            <input type="text" name="search" class="form-control" 
                   placeholder="Tìm theo tên sản phẩm..." value="{{ request('search') }}">
            <button class="btn btn-primary">Tìm kiếm</button>
        </div>
    </form>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Tên Sản Phẩm</th>
                <th>Danh Mục</th>
                <th>Giá (VNĐ)</th>
                <th>Tồn Kho</th>
                <th>Trạng Thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category }}</td>
                <td class="text-end">{{ number_format($product->price) }}</td>
                <td class="text-center">{{ $product->quantity }}</td>
                <td>
                    @if($product->quantity == 0)
                        <span class="badge bg-danger">Hết hàng</span>
                    @elseif($product->quantity < 5)
                        <span class="badge bg-warning text-dark">Sắp hết hàng</span>
                    @else
                        <span class="badge bg-success">Còn hàng</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Cập nhật kho</a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Xóa sản phẩm này?')">Xóa</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center">Chưa có sản phẩm nào.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $products->links() }}
</div>
@endsection