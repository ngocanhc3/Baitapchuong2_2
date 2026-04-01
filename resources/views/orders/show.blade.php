@extends('layouts.app')
@section('page_title','📄 Chi tiết đơn hàng')
@section('content')

<div class="container py-4">

    <div class="card shadow border-0 mb-3">
        <div class="card-body">

            <h4 class="fw-bold">👤 {{ $order->customer_name }}</h4>

            <p class="text-muted mb-0">Mã đơn: #{{ $order->id }}</p>

        </div>
    </div>

    <div class="card shadow border-0">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">📦 Sản phẩm trong đơn</h5>
        </div>

        <div class="card-body p-0">

            <table class="table table-hover mb-0 align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Sản phẩm</th>
                        <th class="text-center">SL</th>
                        <th class="text-end">Giá</th>
                        <th class="text-end">Thành tiền</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($order->items as $i)
                    <tr>
                        <td>{{ $i->product->name }}</td>

                        <td class="text-center">
                            <span class="badge bg-primary">
                                {{ $i->quantity }}
                            </span>
                        </td>

                        <td class="text-end">
                            {{ number_format($i->price) }}
                        </td>

                        <td class="text-end fw-bold text-success">
                            {{ number_format($i->price * $i->quantity) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

        <div class="card-footer text-end">
            <h5 class="mb-0">
                💰 Tổng:
                <span class="text-success">
                    {{ number_format($order->total) }} VNĐ
                </span>
            </h5>
        </div>

    </div>

</div>

@endsection