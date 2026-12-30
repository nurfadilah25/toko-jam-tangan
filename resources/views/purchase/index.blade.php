<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <a href="{{ route('purchase.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="purchasesTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Pembelian</th>
                        <th>Tanggal</th>
                        <th>Pemasok</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Dicatat Oleh</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchases as $purchase)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><code>{{ $purchase->purchase_code }}</code></td>
                            <td class="text-nowrap">{{ $purchase->purchase_date?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td>{{ $purchase->supplier?->name ?? '-' }}</td>
                            <td>{{ $purchase->items_count }} produk</td>
                            <td class="text-nowrap fw-semibold">Rp {{ number_format($purchase->total_amount, 0, ',', '.') }}</td>
                            <td>
                                @if ($purchase->status === 'selesai')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Selesai</span>
                                @elseif ($purchase->status === 'draft')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Draft</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Dibatalkan</span>
                                @endif
                            </td>
                            <td>{{ $purchase->user?->name ?? '-' }}</td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Pembelian" data-bs-toggle="modal" data-bs-target="#detailModal"
                                        data-url="{{ route('purchase.show', $purchase->id) }}"
                                        data-title="Detail Pembelian" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    @if ($purchase->status !== 'selesai')
                                        <a href="{{ route('purchase.edit', $purchase->id) }}"
                                            class="btn-action btn-action-edit" title="Ubah" aria-label="Ubah Pembelian">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                            aria-label="Hapus Pembelian" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                            data-url="{{ route('purchase.destroy', $purchase->id) }}">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app>
