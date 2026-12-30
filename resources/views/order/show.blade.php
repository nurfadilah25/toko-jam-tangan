<table class="table table-sm table-borderless mb-3 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 150px;">Kode Pesanan</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold"><code>{{ $order->order_code }}</code></td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Tanggal Pesanan</th>
            <td>:</td>
            <td class="fw-bold">{{ $order->order_date?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Nama Pelanggan</th>
            <td>:</td>
            <td class="fw-bold">{{ $order->customer_name }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">No. Telepon</th>
            <td>:</td>
            <td class="fw-bold">{{ $order->phone }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dicatat Oleh</th>
            <td>:</td>
            <td class="fw-bold">{{ $order->user?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Status</th>
            <td>:</td>
            <td class="fw-bold">
                @if ($order->status === 'selesai')
                    <span class="badge bg-success-subtle text-success border border-success-subtle">Selesai</span>
                @elseif ($order->status === 'menunggu_pembayaran')
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Menunggu Pembayaran</span>
                @else
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Dibatalkan</span>
                @endif
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Catatan</th>
            <td>:</td>
            <td class="fw-bold">{{ $order->notes ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dibuat Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $order->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Diperbarui Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $order->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
    </tbody>
</table>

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
            @foreach ($order->items as $item)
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
                <th colspan="5" class="text-end">Total</th>
                <th class="text-end text-nowrap text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</div>
