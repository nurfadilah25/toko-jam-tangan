<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = Payment::with(['order', 'user'])
            ->latest()
            ->get();

        return view('payment.index', [
            'title' => 'Pembayaran',
            'payments' => $payments,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $orders = Order::where('status', 'menunggu_pembayaran')
            ->withSum('payments', 'amount')
            ->latest('order_date')
            ->get()
            ->map(function (Order $order) {
                $paid = (int) ($order->payments_sum_amount ?? 0);
                $order->remaining_amount = max(0, $order->total_amount - $paid);

                return $order;
            })
            ->filter(fn (Order $order) => $order->remaining_amount > 0)
            ->values();

        return view('payment.create', [
            'title' => 'Tambah Pembayaran',
            'orders' => $orders,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'payment_method' => ['required', Rule::in(['tunai', 'transfer'])],
            'amount' => ['required', 'integer', 'min:1'],
            'payment_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ], [
            'order_id.required' => 'Pesanan wajib dipilih.',
            'order_id.exists' => 'Pesanan yang dipilih tidak valid.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran harus tunai atau transfer.',
            'amount.required' => 'Nominal pembayaran wajib diisi.',
            'amount.integer' => 'Nominal pembayaran harus berupa angka bulat.',
            'amount.min' => 'Nominal pembayaran minimal Rp 1.',
            'payment_date.required' => 'Tanggal pembayaran wajib diisi.',
            'payment_date.date' => 'Format tanggal pembayaran tidak valid.',
            'notes.string' => 'Catatan harus berupa teks.',
        ]);

        try {
            $businessError = null;
            $amountError = null;
            $isPaidOff = false;

            DB::transaction(function () use ($validated, &$businessError, &$amountError, &$isPaidOff) {
                $order = Order::whereKey($validated['order_id'])->lockForUpdate()->firstOrFail();

                if ($order->status !== 'menunggu_pembayaran') {
                    $businessError = 'Pembayaran hanya dapat dicatat untuk pesanan berstatus menunggu pembayaran.';

                    return;
                }

                $totalPaid = (int) $order->payments()->sum('amount');
                $remaining = max(0, $order->total_amount - $totalPaid);

                if ($remaining <= 0) {
                    $businessError = 'Pesanan ini sudah lunas.';

                    return;
                }

                $amount = (int) $validated['amount'];

                if ($amount > $remaining) {
                    $amountError = 'Nominal pembayaran tidak boleh melebihi sisa tagihan.';

                    return;
                }

                Payment::create([
                    'order_id' => $order->id,
                    'user_id' => auth()->id(),
                    'payment_method' => $validated['payment_method'],
                    'amount' => $amount,
                    'payment_date' => $validated['payment_date'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                if (($totalPaid + $amount) >= $order->total_amount) {
                    $order->update(['status' => 'selesai']);
                    $isPaidOff = true;
                }
            });

            if ($amountError !== null) {
                return back()
                    ->withInput()
                    ->withErrors(['amount' => $amountError]);
            }

            if ($businessError !== null) {
                return back()
                    ->withInput()
                    ->with('error', $businessError);
            }

            $message = $isPaidOff
                ? 'Pembayaran berhasil dicatat dan pesanan telah lunas (selesai).'
                : 'Pembayaran berhasil dicatat.';

            return redirect()->route('payment.index')->with('success', $message);
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan pembayaran. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        $payment->load(['order.items.product', 'user']);

        return view('payment.show', [
            'payment' => $payment,
        ]);
    }
}
