<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with(['user'])
            ->withCount('items')
            ->latest()
            ->get();

        return view('order.index', [
            'title' => 'Pesanan',
            'orders' => $orders,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('order.create', [
            'title' => 'Tambah Pesanan',
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateOrder($request);

        try {
            $stockError = null;

            DB::transaction(function () use ($validated, &$stockError) {
                [$itemsData, $totalAmount] = $this->prepareItems($validated['items']);

                $qtyByProduct = $this->aggregateQtyByProduct($itemsData);
                $lockedProducts = [];

                foreach ($qtyByProduct as $productId => $qty) {
                    $product = Product::whereKey($productId)->lockForUpdate()->firstOrFail();

                    if ($product->stock < $qty) {
                        $stockError = "Stok produk {$product->name} tidak mencukupi (tersedia: {$product->stock}).";

                        return;
                    }

                    $lockedProducts[$productId] = $product;
                }

                foreach ($qtyByProduct as $productId => $qty) {
                    $lockedProducts[$productId]->decrement('stock', $qty);
                }

                $order = Order::create([
                    'order_code' => $this->generateOrderCode($validated['order_date']),
                    'user_id' => auth()->id(),
                    'customer_name' => $validated['customer_name'],
                    'phone' => $validated['phone'],
                    'order_date' => $validated['order_date'],
                    'total_amount' => $totalAmount,
                    'status' => 'menunggu_pembayaran',
                    'notes' => $validated['notes'] ?? null,
                ]);

                $order->items()->createMany($itemsData);
            });

            if ($stockError !== null) {
                return back()
                    ->withInput()
                    ->with('error', $stockError);
            }

            return redirect()->route('order.index')->with('success', 'Pesanan berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan pesanan. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);

        return view('order.show', [
            'order' => $order,
        ]);
    }

    /**
     * Cancel an unpaid order and restore product stocks once.
     */
    public function cancel(Order $order)
    {
        if ($order->status !== 'menunggu_pembayaran') {
            return back()->with('error', 'Hanya pesanan dengan status menunggu pembayaran yang dapat dibatalkan.');
        }

        if ($order->hasPayments()) {
            return back()->with('error', 'Pesanan yang sudah memiliki pembayaran tidak dapat dibatalkan.');
        }

        try {
            $errorMessage = null;

            DB::transaction(function () use ($order, &$errorMessage) {
                $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

                if ($lockedOrder->status !== 'menunggu_pembayaran') {
                    $errorMessage = 'Hanya pesanan dengan status menunggu pembayaran yang dapat dibatalkan.';

                    return;
                }

                if ($lockedOrder->hasPayments()) {
                    $errorMessage = 'Pesanan yang sudah memiliki pembayaran tidak dapat dibatalkan.';

                    return;
                }

                $lockedOrder->load('items');

                $qtyByProduct = [];
                foreach ($lockedOrder->items as $item) {
                    $qtyByProduct[$item->product_id] = ($qtyByProduct[$item->product_id] ?? 0) + $item->qty;
                }

                ksort($qtyByProduct);

                foreach ($qtyByProduct as $productId => $qty) {
                    $product = Product::whereKey($productId)->lockForUpdate()->firstOrFail();
                    $product->increment('stock', $qty);
                }

                $lockedOrder->update([
                    'status' => 'dibatalkan',
                ]);
            });

            if ($errorMessage !== null) {
                return back()->with('error', $errorMessage);
            }

            return redirect()->route('order.index')->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat membatalkan pesanan. Silakan coba lagi.');
        }
    }

    /**
     * Validate order request payload with Indonesian messages.
     *
     * @return array<string, mixed>
     */
    private function validateOrder(Request $request): array
    {
        return $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'order_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'integer', 'min:0'],
        ], [
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'customer_name.string' => 'Nama pelanggan harus berupa teks.',
            'customer_name.max' => 'Nama pelanggan maksimal 255 karakter.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon maksimal 50 karakter.',
            'order_date.required' => 'Tanggal pesanan wajib diisi.',
            'order_date.date' => 'Format tanggal pesanan tidak valid.',
            'notes.string' => 'Catatan harus berupa teks.',
            'items.required' => 'Minimal harus ada 1 item produk.',
            'items.array' => 'Format daftar item tidak valid.',
            'items.min' => 'Minimal harus ada 1 item produk.',
            'items.*.product_id.required' => 'Produk pada setiap baris wajib dipilih.',
            'items.*.product_id.exists' => 'Produk yang dipilih tidak valid.',
            'items.*.qty.required' => 'Jumlah (qty) wajib diisi.',
            'items.*.qty.integer' => 'Jumlah (qty) harus berupa angka bulat.',
            'items.*.qty.min' => 'Jumlah (qty) minimal 1.',
            'items.*.unit_price.required' => 'Harga satuan wajib diisi.',
            'items.*.unit_price.integer' => 'Harga satuan harus berupa angka bulat.',
            'items.*.unit_price.min' => 'Harga satuan tidak boleh kurang dari 0.',
        ]);
    }

    /**
     * Calculate item subtotals and total amount on server-side.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array{0: array<int, array<string, int>>, 1: int}
     */
    private function prepareItems(array $items): array
    {
        $itemsData = [];
        $totalAmount = 0;

        foreach ($items as $item) {
            $qty = (int) $item['qty'];
            $unitPrice = (int) $item['unit_price'];
            $subtotal = $qty * $unitPrice;

            $itemsData[] = [
                'product_id' => (int) $item['product_id'],
                'qty' => $qty,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
            ];

            $totalAmount += $subtotal;
        }

        return [$itemsData, $totalAmount];
    }

    /**
     * Aggregate quantities per product ID sorted to prevent deadlocks.
     *
     * @param  array<int, array<string, int>>  $itemsData
     * @return array<int, int>
     */
    private function aggregateQtyByProduct(array $itemsData): array
    {
        $qtyByProduct = [];
        foreach ($itemsData as $item) {
            $productId = $item['product_id'];
            $qtyByProduct[$productId] = ($qtyByProduct[$productId] ?? 0) + $item['qty'];
        }

        ksort($qtyByProduct);

        return $qtyByProduct;
    }

    /**
     * Generate unique order code in ORD-YYYYMMDD-XXX format.
     */
    private function generateOrderCode(string $orderDate): string
    {
        $dateSegment = Carbon::parse($orderDate)->format('Ymd');
        $prefix = "ORD-{$dateSegment}-";

        $lastCode = Order::where('order_code', 'like', "{$prefix}%")
            ->lockForUpdate()
            ->orderByDesc('order_code')
            ->value('order_code');

        $nextNumber = $lastCode
            ? ((int) substr($lastCode, strrpos($lastCode, '-') + 1)) + 1
            : 1;

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
