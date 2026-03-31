@extends('layouts.app')

@section('title', 'Danh Sách Đơn Hàng')

@section('content')
<div class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="mb-0"><i class="bi bi-list-ul"></i> Danh Sách Đơn Hàng</h1>
            </div>
            <div class="col-auto">
                <a href="{{ route('orders.create') }}" class="btn btn-light">
                    <i class="bi bi-plus-circle"></i> Tạo Đơn Mới
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        @if($orders->count() > 0)
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th><i class="bi bi-hash"></i> ID</th>
                                <th><i class="bi bi-person"></i> Tên Khách Hàng</th>
                                <th><i class="bi bi-box2"></i> Số Sản Phẩm</th>
                                <th><i class="bi bi-cash-coin"></i> Tổng Tiền</th>
                                <th><i class="bi bi-info-circle"></i> Trạng Thái</th>
                                <th><i class="bi bi-calendar3"></i> Ngày Tạo</th>
                                <th><i class="bi bi-gear"></i> Hành Động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary">#{{ $order->id }}</span>
                                    </td>
                                    <td class="fw-500">{{ $order->customer_name }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $order->items()->count() }} sản phẩm</span>
                                    </td>
                                    <td class="fw-bold text-success">
                                        {{ number_format($order->total_amount, 0, ',', '.') }} ₫
                                    </td>
                                    <td>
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
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</small>
                                    </td>
                                    <td>
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info" title="Xem chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-warning" title="Sửa">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Xóa" 
                                                onclick="return confirm('Bạn chắc chắn muốn xóa đơn hàng này?');">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-light">
                    {{ $orders->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @else
            <div class="card text-center py-5">
                <div class="card-body">
                    <i class="bi bi-inbox display-4 text-muted"></i>
                    <h5 class="card-title mt-3">Không có đơn hàng nào</h5>
                    <p class="card-text text-muted">Tạo đơn hàng đầu tiên của bạn ngay bây giờ</p>
                    <a href="{{ route('orders.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tạo Đơn Hàng
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
