<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <a href="{{ route('order.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="ordersTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Pesanan</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>No. Telepon</th>
                        <th>Item</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Dicatat Oleh</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><code>{{ $order->order_code }}</code></td>
                            <td class="text-nowrap">{{ $order->order_date?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td class="text-nowrap">{{ $order->phone }}</td>
                            <td>{{ $order->items_count }} produk</td>
                            <td class="text-nowrap fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td>
                                @if ($order->status === 'selesai')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Selesai</span>
                                @elseif ($order->status === 'menunggu_pembayaran')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Menunggu Pembayaran</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Dibatalkan</span>
                                @endif
                            </td>
                            <td>{{ $order->user?->name ?? '-' }}</td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Pesanan" data-bs-toggle="modal" data-bs-target="#detailModal"
                                        data-url="{{ route('order.show', $order->id) }}"
                                        data-title="Detail Pesanan" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    @if ($order->status === 'menunggu_pembayaran' && ! $order->hasPayments())
                                        <button type="button" class="btn-action btn-action-delete btn-action-cancel"
                                            title="Batalkan Pesanan" aria-label="Batalkan Pesanan"
                                            data-bs-toggle="modal" data-bs-target="#cancelOrderModal"
                                            data-url="{{ route('order.cancel', $order->id) }}"
                                            data-code="{{ $order->order_code }}">
                                            <i class="fa-solid fa-ban"></i>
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

    @push('modals')
        <div class="modal fade custom-modal" id="cancelOrderModal" tabindex="-1"
            aria-labelledby="cancelOrderModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold text-danger" id="cancelOrderModalLabel">Konfirmasi Pembatalan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form id="cancelOrderForm" method="post">
                        @csrf
                        @method('PATCH')
                        <div class="modal-body">
                            <p class="mb-0 small text-secondary" id="cancelOrderModalMessage">
                                Apakah Anda yakin ingin membatalkan pesanan ini? Stok produk akan dikembalikan.
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light border rounded-3 px-3"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-cancel">
                                <i class="fa-solid fa-ban"></i>
                                <span>Ya, Batalkan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endpush

    @push('scripts')
        <script>
            $(document).on('click', '.btn-action-cancel', function() {
                const button = $(this);
                const code = button.data('code');

                $('#cancelOrderModalMessage').text(
                    'Apakah Anda yakin ingin membatalkan pesanan ' + code + '? Stok produk akan dikembalikan.'
                );
                $('#cancelOrderForm').attr('action', button.data('url'));
            });
        </script>
    @endpush
</x-app>
