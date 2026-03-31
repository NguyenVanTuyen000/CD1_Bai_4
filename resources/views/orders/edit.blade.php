@extends('layouts.app')

@section('title', 'Sửa Đơn Hàng')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="mb-0"><i class="bi bi-pencil-square"></i> Sửa Đơn Hàng #{{ $order->id }}</h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('orders.update', $order) }}" method="POST" id="orderForm" data-item-count="{{ $order->items->count() }}">
                    @csrf
                    @method('PUT')

                    <!-- Customer Name -->
                    <div class="mb-4">
                        <label for="customer_name" class="form-label">
                            <i class="bi bi-person"></i> Tên Khách Hàng <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('customer_name') is-invalid @enderror" 
                               id="customer_name" name="customer_name" 
                               value="{{ old('customer_name', $order->customer_name) }}" 
                               placeholder="Nhập tên khách hàng"
                               required>
                        @error('customer_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="mb-4">
                        <label for="status" class="form-label">
                            <i class="bi bi-info-circle"></i> Trạng Thái <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="pending" @selected(old('status', $order->status) === 'pending')>
                                <i class="bi bi-clock"></i> Chờ Xử Lý
                            </option>
                            <option value="processing" @selected(old('status', $order->status) === 'processing')>
                                <i class="bi bi-hourglass-split"></i> Đang Xử Lý
                            </option>
                            <option value="completed" @selected(old('status', $order->status) === 'completed')>
                                <i class="bi bi-check-circle"></i> Hoàn Thành
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="mb-4">
                        <label for="notes" class="form-label">
                            <i class="bi bi-sticky"></i> Ghi Chú
                        </label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" 
                                  placeholder="Nhập ghi chú (tùy chọn)"
                                  rows="3">{{ old('notes', $order->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Order Items -->
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="bi bi-box2"></i> Danh Sách Sản Phẩm <span class="text-danger">*</span>
                        </label>
                        <div id="itemsContainer">
                            @foreach($order->items as $index => $item)
                                <div class="item-row card card-body bg-light mb-3">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label class="form-label">Tên Sản Phẩm</label>
                                            <input type="text" class="form-control @error("items.$index.product_name") is-invalid @enderror" 
                                                   name="items[{{ $index }}][product_name]" 
                                                   value="{{ old("items.$index.product_name", $item->product_name) }}"
                                                   placeholder="VD: iPhone 15"
                                                   required>
                                            @error("items.$index.product_name")
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Số Lượng</label>
                                            <input type="number" class="form-control @error("items.$index.quantity") is-invalid @enderror" 
                                                   name="items[{{ $index }}][quantity]" 
                                                   value="{{ old("items.$index.quantity", $item->quantity) }}" 
                                                   min="1" required>
                                            @error("items.$index.quantity")
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Giá (₫)</label>
                                            <input type="number" class="form-control @error("items.$index.unit_price") is-invalid @enderror" 
                                                   name="items[{{ $index }}][unit_price]" 
                                                   value="{{ old("items.$index.unit_price", $item->unit_price) }}" 
                                                   step="0.01" min="0.01" required>
                                            @error("items.$index.unit_price")
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger w-100 removeItem" style="display:none;">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" class="btn btn-outline-primary" id="addItemBtn">
                            <i class="bi bi-plus-circle"></i> Thêm Sản Phẩm
                        </button>

                        @error('items')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Actions -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle"></i> Cập Nhật
                        </button>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary btn-lg">
                            <i class="bi bi-x-circle"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const addItemBtn = document.getElementById('addItemBtn');
    const itemsContainer = document.getElementById('itemsContainer');
    const orderForm = document.getElementById('orderForm');
    let itemCount = parseInt(orderForm.getAttribute('data-item-count')) || 0;

    addItemBtn.addEventListener('click', function() {
        const newItem = document.createElement('div');
        newItem.className = 'item-row card card-body bg-light mb-3';
        newItem.innerHTML = `
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label">Tên Sản Phẩm</label>
                    <input type="text" class="form-control" 
                           name="items[${itemCount}][product_name]" 
                           placeholder="VD: iPhone 15"
                           required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Số Lượng</label>
                    <input type="number" class="form-control" 
                           name="items[${itemCount}][quantity]" 
                           value="1" min="1" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Giá (₫)</label>
                    <input type="number" class="form-control" 
                           name="items[${itemCount}][unit_price]" 
                           value="0" step="0.01" min="0.01" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-danger w-100 removeItem">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
        itemsContainer.appendChild(newItem);
        itemCount++;
        updateRemoveButtons();
    });

    function updateRemoveButtons() {
        const removeButtons = document.querySelectorAll('.removeItem');
        removeButtons.forEach((btn, index) => {
            if (document.querySelectorAll('.item-row').length > 1) {
                btn.style.display = 'block';
            } else {
                btn.style.display = 'none';
            }
        });
    }

    document.addEventListener('click', function(e) {
        if (e.target.closest('.removeItem')) {
            e.preventDefault();
            e.target.closest('.item-row').remove();
            updateRemoveButtons();
        }
    });

    updateRemoveButtons();
});
</script>
@endsection
