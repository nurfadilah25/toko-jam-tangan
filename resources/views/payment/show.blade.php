<table class="table table-sm table-borderless mb-3 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 160px;">Kode Pesanan</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold"><code>{{ $payment->order?->order_code ?? '-' }}</code></td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Pelanggan</th>
            <td>:</td>
            <td class="fw-bold">{{ $payment->order?->customer_name ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Tanggal Pembayaran</th>
            <td>:</td>
            <td class="fw-bold">{{ $payment->payment_date?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Metode Pembayaran</th>
            <td>:</td>
            <td class="fw-bold">
                @if ($payment->payment_method === 'tunai')
                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Tunai</span>
                @else
                    <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle">Transfer</span>
                @endif
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Nominal Pembayaran</th>
            <td>:</td>
            <td class="fw-bold text-primary">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Total Tagihan Pesanan</th>
            <td>:</td>
            <td class="fw-bold">Rp {{ number_format($payment->order?->total_amount ?? 0, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Status Pesanan</th>
            <td>:</td>
            <td class="fw-bold">
                @if ($payment->order?->status === 'selesai')
                    <span class="badge bg-success-subtle text-success border border-success-subtle">Selesai</span>
                @elseif ($payment->order?->status === 'menunggu_pembayaran')
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Menunggu Pembayaran</span>
                @else
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Dibatalkan</span>
                @endif
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dicatat Oleh</th>
            <td>:</td>
            <td class="fw-bold">{{ $payment->user?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Catatan</th>
            <td>:</td>
            <td class="fw-bold">{{ $payment->notes ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dibuat Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $payment->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
    </tbody>
</table>

@if ($payment->order?->items?->isNotEmpty())
    <div class="table-responsive">
        <table class="table table-sm table-bordered mb-0 small align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>SKU</th>
                    <th>Produk</th>
                    <th class="text-end">Qty</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($payment->order->items as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><code>{{ $item->product?->sku ?? '-' }}</code></td>
                        <td>{{ $item->product?->name ?? '-' }}</td>
                        <td class="text-end">{{ $item->qty }}</td>
                        <td class="text-end text-nowrap">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td class="text-end text-nowrap fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="5" class="text-end">Total Pesanan</th>
                    <th class="text-end text-nowrap text-primary">Rp {{ number_format($payment->order->total_amount, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
@endif
