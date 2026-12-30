<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'user'])
            ->withCount('items')
            ->latest()
            ->get();

        return view('purchase.index', [
            'title' => 'Pembelian',
            'purchases' => $purchases,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('purchase.create', [
            'title' => 'Tambah Pembelian',
            'suppliers' => Supplier::orderBy('name')->get(),
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validatePurchase($request);

        try {
            DB::transaction(function () use ($validated) {
                [$itemsData, $totalAmount] = $this->prepareItems($validated['items']);

                $purchase = Purchase::create([
                    'purchase_code' => $this->generatePurchaseCode($validated['purchase_date']),
                    'supplier_id' => $validated['supplier_id'],
                    'user_id' => auth()->id(),
                    'purchase_date' => $validated['purchase_date'],
                    'total_amount' => $totalAmount,
                    'status' => $validated['status'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                $purchase->items()->createMany($itemsData);

                if ($validated['status'] === 'selesai') {
                    $this->incrementProductStocks($itemsData);
                }
            });

            return redirect()->route('purchase.index')->with('success', 'Pembelian berhasil ditambahkan.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan pembelian. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'user', 'items.product']);

        return view('purchase.show', [
            'purchase' => $purchase,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Purchase $purchase)
    {
        if ($purchase->status === 'selesai') {
            return redirect()
                ->route('purchase.index')
                ->with('error', 'Pembelian yang sudah selesai tidak dapat diubah.');
        }

        $purchase->load('items');

        return view('purchase.edit', [
            'title' => 'Ubah Pembelian',
            'purchase' => $purchase,
            'suppliers' => Supplier::orderBy('name')->get(),
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Purchase $purchase)
    {
        if ($purchase->status === 'selesai') {
            return redirect()
                ->route('purchase.index')
                ->with('error', 'Pembelian yang sudah selesai tidak dapat diubah.');
        }

        $validated = $this->validatePurchase($request);

        try {
            $locked = false;

            DB::transaction(function () use ($purchase, $validated, &$locked) {
                $lockedPurchase = Purchase::whereKey($purchase->id)->lockForUpdate()->firstOrFail();

                if ($lockedPurchase->status === 'selesai') {
                    $locked = true;

                    return;
                }

                [$itemsData, $totalAmount] = $this->prepareItems($validated['items']);

                $lockedPurchase->update([
                    'supplier_id' => $validated['supplier_id'],
                    'purchase_date' => $validated['purchase_date'],
                    'total_amount' => $totalAmount,
                    'status' => $validated['status'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                $lockedPurchase->items()->delete();
                $lockedPurchase->items()->createMany($itemsData);

                if ($validated['status'] === 'selesai') {
                    $this->incrementProductStocks($itemsData);
                }
            });

            if ($locked) {
                return redirect()
                    ->route('purchase.index')
                    ->with('error', 'Pembelian yang sudah selesai tidak dapat diubah.');
            }

            return redirect()->route('purchase.index')->with('success', 'Pembelian berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui pembelian. Silakan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Purchase $purchase)
    {
        if ($purchase->status === 'selesai') {
            return back()->with('error', 'Pembelian yang sudah selesai tidak dapat dihapus.');
        }

        try {
            $locked = false;

            DB::transaction(function () use ($purchase, &$locked) {
                $lockedPurchase = Purchase::whereKey($purchase->id)->lockForUpdate()->firstOrFail();

                if ($lockedPurchase->status === 'selesai') {
                    $locked = true;

                    return;
                }

                $lockedPurchase->delete();
            });

            if ($locked) {
                return back()->with('error', 'Pembelian yang sudah selesai tidak dapat dihapus.');
            }

            return redirect()->route('purchase.index')->with('success', 'Pembelian berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menghapus pembelian. Silakan coba lagi.');
        }
    }

    /**
     * Validate purchase request payload with Indonesian messages.
     *
     * @return array<string, mixed>
     */
    private function validatePurchase(Request $request): array
    {
        return $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_date' => ['required', 'date'],
            'status' => ['required', Rule::in(['draft', 'selesai', 'dibatalkan'])],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'integer', 'min:0'],
        ], [
            'supplier_id.required' => 'Pemasok wajib dipilih.',
            'supplier_id.exists' => 'Pemasok yang dipilih tidak valid.',
            'purchase_date.required' => 'Tanggal pembelian wajib diisi.',
            'purchase_date.date' => 'Format tanggal pembelian tidak valid.',
            'status.required' => 'Status pembelian wajib dipilih.',
            'status.in' => 'Status pembelian tidak valid.',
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
     * Increment product stocks atomically using row-level locking.
     *
     * @param  array<int, array<string, int>>  $itemsData
     */
    private function incrementProductStocks(array $itemsData): void
    {
        $qtyByProduct = [];
        foreach ($itemsData as $item) {
            $productId = $item['product_id'];
            $qtyByProduct[$productId] = ($qtyByProduct[$productId] ?? 0) + $item['qty'];
        }

        ksort($qtyByProduct);

        foreach ($qtyByProduct as $productId => $qty) {
            $product = Product::whereKey($productId)->lockForUpdate()->firstOrFail();
            $product->increment('stock', $qty);
        }
    }

    /**
     * Generate unique purchase code in PO-YYYYMMDD-XXX format.
     */
    private function generatePurchaseCode(string $purchaseDate): string
    {
        $dateSegment = Carbon::parse($purchaseDate)->format('Ymd');
        $prefix = "PO-{$dateSegment}-";

        $lastCode = Purchase::where('purchase_code', 'like', "{$prefix}%")
            ->lockForUpdate()
            ->orderByDesc('purchase_code')
            ->value('purchase_code');

        $nextNumber = $lastCode
            ? ((int) substr($lastCode, strrpos($lastCode, '-') + 1)) + 1
            : 1;

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
