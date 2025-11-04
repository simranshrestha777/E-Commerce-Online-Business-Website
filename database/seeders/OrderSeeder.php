<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\User;

class OrderSeeder extends Seeder
{
    public function run()
    {
        // Make sure at least one user exists
        $user = User::first() ?? User::factory()->create();

        // Get some products for dummy order items
        $products = Product::take(5)->get();

        for ($i = 1; $i <= 5; $i++) {

            // Create order
            $order = Order::create([
                'order_number' => 'ORD' . rand(1000, 9999),
                'user_id' => $user->id,
                'total' => 0, // We'll calculate after adding items
                'status' => 'pending',
            ]);

            // Create order details
            $details = OrderDetail::create([
                'order_num' => $order->order_number,
                'name' => 'Customer ' . $i,
                'email' => 'customer' . $i . '@example.com',
                'phone' => '980000000' . $i,
                'address' => $i . ' Example Street, Kathmandu, Nepal',
                'status' => 'pending',
                'total_price' => 0, // Will update after items
            ]);

            $orderTotal = 0;

            // Add 1-3 random order items
            foreach ($products->random(rand(1,3)) as $product) {
                $quantity = rand(1, 3);
                $price = $product->price;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                ]);

                $orderTotal += $quantity * $price;
            }

            // Update total in orders and order details
            $order->update(['total' => $orderTotal]);
            $details->update(['total_price' => $orderTotal]);
        }

        echo "5 dummy orders with items and details created successfully!\n";
    }
}
