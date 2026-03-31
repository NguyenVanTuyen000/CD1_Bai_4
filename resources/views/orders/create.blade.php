@extends('layouts.app')

@section('title', 'Tạo Đơn Hàng')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 class="mb-0"><i class="bi bi-plus-circle"></i> Tạo Đơn Hàng Mới</h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                    @csrf

                    <!-- Customer Name -->
                    <div class="mb-4">
                        <label for="customer_name" class="form-label">
                            <i class="bi bi-person"></i> Tên Khách Hàng <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('customer_name') is-invalid @enderror" 
                               id="customer_name" name="customer_name" 
                               value="{{ old('customer_name') }}" 
                               placeholder="Nhập tên khách hàng"
                               required>
                        @error('customer_name')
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
                                  rows="3">{{ old('notes') }}</textarea>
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
                            <div class="item-row card card-body bg-light mb-3">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">Tên Sản Phẩm</label>
                                        <input type="text" class="form-control @error('items.0.product_name') is-invalid @enderror" 
                                               name="items[0][product_name]" 
                                               placeholder="VD: iPhone 15"
                                               required>
                                        @error('items.0.product_name')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Số Lượng</label>
                                        <input type="number" class="form-control @error('items.0.quantity') is-invalid @enderror" 
                                               name="items[0][quantity]" 
                                               value="1" min="1" required>
                                        @error('items.0.quantity')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Giá (₫)</label>
                                        <input type="number" class="form-control @error('items.0.unit_price') is-invalid @enderror" 
                                               name="items[0][unit_price]" 
                                               value="0" step="0.01" min="0.01" required>
                                        @error('items.0.unit_price')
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
                        </div>

                        <button type="button" class="btn btn-outline-primary" id="addItemBtn">
                            <i class="bi bi-plus-circle"></i> Thêm Sản Phẩm
                        </button>

                        @error('items')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                        @error('items.*.product_name')
                            <div class="alert alert-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Actions -->
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle"></i> Tạo Đơn Hàng
                        </button>
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-lg">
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
    let itemCount = 1;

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
