@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-warning">
            <h4>Cập Nhật Tồn Kho: {{ $product->name }}</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Số lượng hiện tại: <strong>{{ $product->quantity }}</strong></label>
                </div>

                <div class="mb-3">
                    <label>Nhập số lượng mới</label>
                    <input type="number" name="quantity" class="form-control" value="{{ $product->quantity }}" required>
                </div>

                <button type="submit" class="btn btn-success">Cập Nhật Tồn Kho</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>
@endsection