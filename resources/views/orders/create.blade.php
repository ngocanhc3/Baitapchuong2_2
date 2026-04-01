@extends('layouts.app')
@section('page_title','➕ Tạo đơn hàng')
@section('content')

<div class="container py-4">

    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">➕ Tạo đơn hàng mới</h4>
        </div>

        <div class="card-body">

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('orders.store') }}">
                @csrf

                <!-- Customer -->
                <div class="mb-3">
                    <label class="form-label">Tên khách hàng</label>
                    <input name="customer_name" class="form-control" placeholder="VD: Nguyễn Văn A">
                </div>

                <hr>

                <h5 class="mb-3">🛒 Chọn sản phẩm</h5>

                <div class="row">
                    @foreach($products as $p)
                    <div class="col-md-6 mb-3">

                        <div class="border rounded p-3 d-flex justify-content-between align-items-center">

                            <div>
                                <div class="fw-bold">{{ $p->name }}</div>
                                <small class="text-muted">{{ number_format($p->price) }} VNĐ</small>
                            </div>

                            <div style="width: 80px;">
                                <input type="number"
                                       name="products[{{ $p->id }}]"
                                       value="0"
                                       min="0"
                                       class="form-control form-control-sm text-center">
                            </div>

                        </div>

                    </div>
                    @endforeach
                </div>

                <div class="text-end mt-3">
                    <button class="btn btn-success px-4">💾 Tạo đơn</button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection