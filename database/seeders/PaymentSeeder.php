<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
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

        $completedOrders = Order::where('status', 'selesai')->get();

        foreach ($completedOrders as $order) {
            if ($order->payments()->exists() || $order->total_amount <= 0) {
                continue;
            }

            $firstAmount = (int) floor($order->total_amount / 2);
            $secondAmount = $order->total_amount - $firstAmount;

            if ($firstAmount > 0 && $secondAmount > 0) {
                Payment::create([
                    'order_id' => $order->id,
                    'user_id' => $user->id,
                    'payment_method' => 'tunai',
                    'amount' => $firstAmount,
                    'payment_date' => $order->order_date?->copy()->addMinutes(15) ?? now(),
                    'notes' => 'Pembayaran tahap pertama (tunai).',
                ]);

                Payment::create([
                    'order_id' => $order->id,
                    'user_id' => $user->id,
                    'payment_method' => 'transfer',
                    'amount' => $secondAmount,
                    'payment_date' => $order->order_date?->copy()->addHours(2) ?? now(),
                    'notes' => 'Pelunasan pesanan melalui transfer bank.',
                ]);
            } else {
                Payment::create([
                    'order_id' => $order->id,
                    'user_id' => $user->id,
                    'payment_method' => 'tunai',
                    'amount' => $order->total_amount,
                    'payment_date' => $order->order_date?->copy()->addMinutes(15) ?? now(),
                    'notes' => 'Pembayaran lunas di toko.',
                ]);
            }
        }
    }
}
