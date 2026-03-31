<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample orders
        $order1 = Order::create([
            'customer_name' => 'Trần Văn A',
            'status' => 'pending',
            'notes' => 'Giao vào buổi sáng',
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_name' => 'Laptop Dell XPS 13',
            'quantity' => 1,
            'unit_price' => 25000000,
            'total_price' => 25000000,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_name' => 'Chuột Logitech MX Master',
            'quantity' => 2,
            'unit_price' => 1500000,
            'total_price' => 3000000,
        ]);

        $order1->calculateTotal();

        // Order 2
        $order2 = Order::create([
            'customer_name' => 'Nguyễn Thị B',
            'status' => 'processing',
            'notes' => null,
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'product_name' => 'iPhone 15 Pro',
            'quantity' => 1,
            'unit_price' => 30000000,
            'total_price' => 30000000,
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'product_name' => 'AirPods Pro',
            'quantity' => 1,
            'unit_price' => 6000000,
            'total_price' => 6000000,
        ]);

        $order2->calculateTotal();

        // Order 3
        $order3 = Order::create([
            'customer_name' => 'Phạm Văn C',
            'status' => 'completed',
            'notes' => 'Giao thành công',
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'product_name' => 'Samsung Galaxy S24',
            'quantity' => 1,
            'unit_price' => 20000000,
            'total_price' => 20000000,
        ]);

        $order3->calculateTotal();
    }
}
