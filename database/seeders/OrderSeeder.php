<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'admin@gmail.com')->first() ?? User::first();
        if (! $user) {
            return;
        }

        $products = Product::all()->keyBy('sku');
        if ($products->isEmpty()) {
            return;
        }

        $orders = [
            [
                'order_code' => 'ORD-20261227-001',
                'customer_name' => 'Andi Wijaya',
                'phone' => '081234567890',
                'order_date' => '2026-12-27 10:15:00',
                'status' => 'selesai',
                'notes' => 'Pembelian langsung di toko, minta bungkus kado.',
                'items' => [
                    ['sku' => 'CAS-F91W-01', 'qty' => 2, 'unit_price' => 275000],
                    ['sku' => 'AC-6598MC-05', 'qty' => 1, 'unit_price' => 1350000],
                ],
            ],
            [
                'order_code' => 'ORD-20261228-002',
                'customer_name' => 'Dewi Lestari',
                'phone' => '082198765432',
                'order_date' => '2026-12-28 14:30:00',
                'status' => 'menunggu_pembayaran',
                'notes' => 'Pelanggan akan transfer sore hari.',
                'items' => [
                    ['sku' => 'SEI-SNXS79-03', 'qty' => 1, 'unit_price' => 2250000],
                ],
            ],
            [
                'order_code' => 'ORD-20261229-003',
                'customer_name' => 'Hendra Kusuma',
                'phone' => '085611223344',
                'order_date' => '2026-12-29 16:45:00',
                'status' => 'dibatalkan',
                'notes' => 'Pelanggan membatalkan pesanan karena salah pilih model.',
                'items' => [
                    ['sku' => 'CAS-GA2100-02', 'qty' => 1, 'unit_price' => 1790000],
                ],
            ],
            [
                'order_code' => 'ORD-20261230-004',
                'customer_name' => 'Rina Permata',
                'phone' => '081355667788',
                'order_date' => '2026-12-30 11:00:00',
                'status' => 'menunggu_pembayaran',
                'notes' => 'Pesanan untuk hadiah ulang tahun.',
                'items' => [
                    ['sku' => 'AC-8673LD-06', 'qty' => 1, 'unit_price' => 1050000],
                    ['sku' => 'CIT-BM7108-09', 'qty' => 1, 'unit_price' => 3450000],
                ],
            ],
        ];

        foreach ($orders as $data) {
            if (Order::where('order_code', $data['order_code'])->exists()) {
                continue;
            }

            $itemsToCreate = [];
            $totalAmount = 0;

            foreach ($data['items'] as $item) {
                $product = $products[$item['sku']] ?? null;
                if (! $product) {
                    continue;
                }

                $subtotal = $item['qty'] * $item['unit_price'];
                $totalAmount += $subtotal;

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $subtotal,
                ];
            }

            if (empty($itemsToCreate)) {
                continue;
            }

            $order = Order::create([
                'order_code' => $data['order_code'],
                'user_id' => $user->id,
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'order_date' => $data['order_date'],
                'total_amount' => $totalAmount,
                'status' => $data['status'],
                'notes' => $data['notes'],
            ]);

            $order->items()->createMany($itemsToCreate);
        }
    }
}
