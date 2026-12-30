<div class="row">
    <div class="col-md-3">
        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('img/noprofil.png') }}"
            alt="Gambar {{ $product->name }}" class="rounded w-100 border" />
    </div>
    <div class="col-md-9">
        <table class="table table-sm table-borderless mb-0 small">
            <tbody>
                <tr>
                    <th class="text-muted fw-medium" style="width: 150px;">SKU</th>
                    <td style="width: 10px;">:</td>
                    <td class="fw-bold"><code>{{ $product->sku }}</code></td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Nama Produk</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $product->name }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Merek</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $product->brand?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Kategori</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $product->category?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Harga Beli</th>
                    <td>:</td>
                    <td class="fw-bold">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Harga Jual</th>
                    <td>:</td>
                    <td class="fw-bold">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Stok</th>
                    <td>:</td>
                    <td class="fw-bold">
                        {{ $product->stock }}
                        @if ($product->stock <= $product->min_stock)
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle ms-1">
                                Stok Menipis
                            </span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Stok Minimum</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $product->min_stock }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Status</th>
                    <td>:</td>
                    <td class="fw-bold">
                        @if ($product->is_active)
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Nonaktif</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Deskripsi</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $product->description ?: '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Dibuat Pada</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $product->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
                </tr>
                <tr>
                    <th class="text-muted fw-medium">Diperbarui Pada</th>
                    <td>:</td>
                    <td class="fw-bold">{{ $product->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
