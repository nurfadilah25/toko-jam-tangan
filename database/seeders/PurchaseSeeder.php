<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class PurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'superadmin@gmail.com')->first() ?? User::first();
        if (! $user) {
            return;
        }

        $suppliers = Supplier::pluck('id', 'name');
        $products = Product::all()->keyBy('sku');

        if ($suppliers->isEmpty() || $products->isEmpty()) {
            return;
        }

        $purchases = [
            [
                'purchase_code' => 'PO-20261220-001',
                'supplier_name' => 'PT Horologi Nusantara',
                'purchase_date' => '2026-12-20',
                'status' => 'selesai',
                'notes' => 'Restock jam tangan Casio & Seiko akhir tahun.',
                'items' => [
                    ['sku' => 'CAS-F91W-01', 'qty' => 10, 'unit_price' => 195000],
                    ['sku' => 'CAS-GA2100-02', 'qty' => 5, 'unit_price' => 1350000],
                ],
            ],
            [
                'purchase_code' => 'PO-20261224-002',
                'supplier_name' => 'CV Waktu Abadi Indonesia',
                'purchase_date' => '2026-12-24',
                'status' => 'selesai',
                'notes' => 'Pengadaan stok Alexandre Christie dan Seiko Chronograph.',
                'items' => [
                    ['sku' => 'SEI-SNXS79-03', 'qty' => 4, 'unit_price' => 1750000],
                    ['sku' => 'AC-6598MC-05', 'qty' => 6, 'unit_price' => 980000],
                ],
            ],
            [
                'purchase_code' => 'PO-20261228-003',
                'supplier_name' => 'PT Citra Arloji Mandiri',
                'purchase_date' => '2026-12-28',
                'status' => 'selesai',
                'notes' => 'Pembelian unit Fossil dan Citizen Eco-Drive.',
                'items' => [
                    ['sku' => 'FOS-FS5304-07', 'qty' => 3, 'unit_price' => 1650000],
                    ['sku' => 'CIT-BM7108-09', 'qty' => 2, 'unit_price' => 2600000],
                ],
            ],
        ];

        foreach ($purchases as $data) {
            if (Purchase::where('purchase_code', $data['purchase_code'])->exists()) {
                continue;
            }

            $supplierId = $suppliers[$data['supplier_name']] ?? $suppliers->first();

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

            $purchase = Purchase::create([
                'purchase_code' => $data['purchase_code'],
                'supplier_id' => $supplierId,
                'user_id' => $user->id,
                'purchase_date' => $data['purchase_date'],
                'total_amount' => $totalAmount,
                'status' => $data['status'],
                'notes' => $data['notes'],
            ]);

            $purchase->items()->createMany($itemsToCreate);
        }
    }
}
