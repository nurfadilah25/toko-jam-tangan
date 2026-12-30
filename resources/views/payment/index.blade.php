<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <a href="{{ route('payment.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="paymentsTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Bayar</th>
                        <th>Metode</th>
                        <th>Nominal</th>
                        <th>Status Pesanan</th>
                        <th>Dicatat Oleh</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><code>{{ $payment->order?->order_code ?? '-' }}</code></td>
                            <td>{{ $payment->order?->customer_name ?? '-' }}</td>
                            <td class="text-nowrap">{{ $payment->payment_date?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                            <td>
                                @if ($payment->payment_method === 'tunai')
                                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Tunai</span>
                                @else
                                    <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle">Transfer</span>
                                @endif
                            </td>
                            <td class="text-nowrap fw-semibold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td>
                                @if ($payment->order?->status === 'selesai')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Selesai</span>
                                @elseif ($payment->order?->status === 'menunggu_pembayaran')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Menunggu Pembayaran</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Dibatalkan</span>
                                @endif
                            </td>
                            <td>{{ $payment->user?->name ?? '-' }}</td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Pembayaran" data-bs-toggle="modal" data-bs-target="#detailModal"
                                        data-url="{{ route('payment.show', $payment->id) }}"
                                        data-title="Detail Pembayaran" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app>
