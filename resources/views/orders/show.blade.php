@extends('layouts.app')

@section('title', 'Chi Tiết Đơn Hàng')

@section('content')
<div class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="mb-0"><i class="bi bi-file-text"></i> Chi Tiết Đơn Hàng #{{ $order->id }}</h1>
            </div>
            <div class="col-auto">
                <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Sửa
                </a>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Quay Lại
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Order Info -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Thông Tin Đơn Hàng</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Mã Đơn:</label>
                        <p class="fw-bold">#{{ $order->id }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Ngày Tạo:</label>
                        <p class="fw-bold">{{ $order->created_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label text-muted">Tên Khách Hàng:</label>
                        <p class="fw-bold fs-5">{{ $order->customer_name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted">Trạng Thái:</label>
                        <p>
                            <span class="badge bg-{{ $order->getStatusColor() }} status-badge">
                                @switch($order->status)
                                    @case('pending')
                                        <i class="bi bi-clock"></i> Chờ Xử Lý
                                        @break
                                    @case('processing')
                                        <i class="bi bi-hourglass-split"></i> Đang Xử Lý
                                        @break
                                    @case('completed')
                                        <i class="bi bi-check-circle"></i> Hoàn Thành
                                        @break
                                @endswitch
                            </span>
                        </p>
                    </div>
                </div>
                @if($order->notes)
                    <div class="row mt-3">
                        <div class="col-12">
                            <label class="form-label text-muted">Ghi Chú:</label>
                            <p class="card bg-light p-3">{{ $order->notes }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Order Items -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-box2"></i> Danh Sách Sản Phẩm</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tên Sản Phẩm</th>
                            <th class="text-center">Số Lượng</th>
                            <th class="text-end">Giá Đơn Vị</th>
                            <th class="text-end">Thành Tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td class="fw-500">{{ $item->product_name }}</td>
                                <td class="text-center">
                                    <span class="badge bg-info">{{ $item->quantity }}</span>
                                </td>
                                <td class="text-end">{{ number_format($item->unit_price, 0, ',', '.') }} ₫</td>
                                <td class="text-end fw-bold text-success">
                                    {{ number_format($item->total_price, 0, ',', '.') }} ₫
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Summary Card -->
    <div class="col-lg-4">
        <div class="card sticky-top" style="top: 100px;">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-calculator"></i> Tóm Tắt</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Số Sản Phẩm:</span>
                    <strong>{{ $order->items->count() }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Tổng Số Lượng:</span>
                    <strong>{{ $order->items->sum('quantity') }}</strong>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <span class="fs-5">Tổng Tiền:</span>
                    <span class="fs-4 fw-bold text-success">
                        {{ number_format($order->total_amount, 0, ',', '.') }} ₫
                    </span>
                </div>
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle"></i>
                    <small>Trạng thái: <strong>
                        @switch($order->status)
                            @case('pending')
                                Chờ xử lý
                                @break
                            @case('processing')
                                Đang xử lý
                                @break
                            @case('completed')
                                Hoàn thành
                                @break
                        @endswitch
                    </strong></small>
                </div>
            </div>
            <div class="card-footer bg-light d-grid gap-2">
                <a href="{{ route('orders.edit', $order) }}" class="btn btn-warning">
                    <i class="bi bi-pencil"></i> Chỉnh Sửa
                </a>
                <form action="{{ route('orders.destroy', $order) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100" 
                            onclick="return confirm('Bạn chắc chắn muốn xóa đơn hàng này?');">
                        <i class="bi bi-trash"></i> Xóa
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
