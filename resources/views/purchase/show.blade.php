<table class="table table-sm table-borderless mb-3 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 150px;">Kode Pembelian</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold"><code>{{ $purchase->purchase_code }}</code></td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Tanggal Pembelian</th>
            <td>:</td>
            <td class="fw-bold">{{ $purchase->purchase_date?->translatedFormat('d F Y') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Pemasok</th>
            <td>:</td>
            <td class="fw-bold">{{ $purchase->supplier?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dicatat Oleh</th>
            <td>:</td>
            <td class="fw-bold">{{ $purchase->user?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Status</th>
            <td>:</td>
            <td class="fw-bold">
                @if ($purchase->status === 'selesai')
                    <span class="badge bg-success-subtle text-success border border-success-subtle">Selesai</span>
                @elseif ($purchase->status === 'draft')
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Draft</span>
                @else
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Dibatalkan</span>
                @endif
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Catatan</th>
            <td>:</td>
            <td class="fw-bold">{{ $purchase->notes ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dibuat Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $purchase->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Diperbarui Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $purchase->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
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
            @foreach ($purchase->items as $item)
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
                <th class="text-end text-nowrap text-primary">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</div>
