@extends('layouts.app')
@section('page_title','🧾 Danh sách đơn hàng')
@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">🧾 Quản lý đơn hàng</h3>

        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            ➕ Tạo đơn
        </a>
    </div>

    <div class="row">

        @foreach($orders as $o)
        <div class="col-md-4 mb-3">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <h5 class="fw-bold">👤 {{ $o->customer_name }}</h5>

                    <p class="mb-2">
                        <span class="badge bg-dark">
                            #{{ $o->id }}
                        </span>
                    </p>

                    <p>
                        💰 Tổng:
                        <span class="fw-bold text-success">
                            {{ number_format($o->total) }} VNĐ
                        </span>
                    </p>

                    <!-- STATUS -->
                    @if($o->status == 'pending')
                        <span class="badge bg-secondary">Pending</span>
                    @elseif($o->status == 'processing')
                        <span class="badge bg-warning text-dark">Processing</span>
                    @else
                        <span class="badge bg-success">Completed</span>
                    @endif

                    <hr>

                    <div class="d-flex gap-2">

                        <a href="{{ route('orders.show',$o->id) }}"
                           class="btn btn-info btn-sm flex-fill">
                            👁 Xem
                        </a>

                        <a href="{{ route('orders.status',$o->id) }}"
                           class="btn btn-dark btn-sm flex-fill">
                            🔄 Đổi
                        </a>

                    </div>

                </div>

            </div>

        </div>
        @endforeach

    </div>

    <div class="mt-3 d-flex justify-content-end">
        {{ $orders->links() }}
    </div>

</div>

@endsection