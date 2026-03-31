<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(): View
    {
        $orders = Order::orderBy('created_at', 'desc')->paginate(10);
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new order.
     */
    public function create(): View
    {
        return view('orders.create');
    }

    /**
     * Store a newly created order in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate input
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0.01',
        ], [
            'customer_name.required' => 'Tên khách hàng là bắt buộc',
            'items.required' => 'Phải có ít nhất một sản phẩm',
            'items.min' => 'Không được để danh sách sản phẩm trống',
            'items.*.product_name.required' => 'Tên sản phẩm là bắt buộc',
            'items.*.quantity.required' => 'Số lượng là bắt buộc',
            'items.*.quantity.min' => 'Số lượng phải lớn hơn 0',
            'items.*.unit_price.required' => 'Giá là bắt buộc',
            'items.*.unit_price.min' => 'Giá phải lớn hơn 0',
        ]);

        // Create order
        $order = Order::create([
            'customer_name' => $validated['customer_name'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending'
        ]);

        // Add order items
        $totalAmount = 0;
        foreach ($validated['items'] as $item) {
            $totalPrice = $item['quantity'] * $item['unit_price'];
            
            OrderItem::create([
                'order_id' => $order->id,
                'product_name' => $item['product_name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $totalPrice
            ]);

            $totalAmount += $totalPrice;
        }

        // Update order total
        $order->update(['total_amount' => $totalAmount]);

        return redirect()->route('orders.show', $order)->with('success', 'Đơn hàng được tạo thành công!');
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order): View
    {
        $order->load('items');
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified order.
     */
    public function edit(Order $order): View
    {
        $order->load('items');
        return view('orders.edit', compact('order'));
    }

    /**
     * Update the specified order in storage.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'status' => 'required|in:pending,processing,completed',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.id' => 'nullable|exists:order_items,id',
            'items.*.product_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0.01',
        ], [
            'customer_name.required' => 'Tên khách hàng là bắt buộc',
            'status.required' => 'Trạng thái là bắt buộc',
            'items.required' => 'Phải có ít nhất một sản phẩm',
            'items.min' => 'Không được để danh sách sản phẩm trống',
        ]);

        // Update order
        $order->update([
            'customer_name' => $validated['customer_name'],
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null
        ]);

        // Delete existing items and recreate them
        $order->items()->delete();

        $totalAmount = 0;
        foreach ($validated['items'] as $item) {
            $totalPrice = $item['quantity'] * $item['unit_price'];
            
            OrderItem::create([
                'order_id' => $order->id,
                'product_name' => $item['product_name'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_price' => $totalPrice
            ]);

            $totalAmount += $totalPrice;
        }

        $order->update(['total_amount' => $totalAmount]);

        return redirect()->route('orders.show', $order)->with('success', 'Đơn hàng được cập nhật thành công!');
    }

    /**
     * Remove the specified order from storage.
     */
    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Đơn hàng được xóa thành công!');
    }
}
