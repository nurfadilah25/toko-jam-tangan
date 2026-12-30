<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="paymentForm" class="form dash-form" action="{{ route('payment.store') }}" method="post">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="inputOrder" class="form-label">Pesanan <span class="text-danger">*</span></label>
                    <select class="form-select select2-default @error('order_id') is-invalid @enderror"
                        id="inputOrder" name="order_id" required
                        data-parsley-required-message="Pesanan wajib dipilih."
                        data-parsley-errors-container="#orderError">
                        <option value="">-- Pilih Pesanan --</option>
                        @foreach ($orders as $order)
                            <option value="{{ $order->id }}"
                                data-total="{{ $order->total_amount }}"
                                data-remaining="{{ $order->remaining_amount }}"
                                @selected(old('order_id') == $order->id)>
                                {{ $order->order_code }} - {{ $order->customer_name }} (Sisa: Rp {{ number_format($order->remaining_amount, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    <div id="orderError"></div>
                    @error('order_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputMethod" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                    <select class="form-select @error('payment_method') is-invalid @enderror" id="inputMethod"
                        name="payment_method" required data-parsley-required-message="Metode pembayaran wajib dipilih.">
                        <option value="tunai" @selected(old('payment_method', 'tunai') === 'tunai')>Tunai</option>
                        <option value="transfer" @selected(old('payment_method') === 'transfer')>Transfer</option>
                    </select>
                    @error('payment_method')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputPaymentDate" class="form-label">Tanggal Pembayaran <span class="text-danger">*</span></label>
                    <input value="{{ old('payment_date', now()->format('Y-m-d\TH:i')) }}" type="datetime-local"
                        class="form-control @error('payment_date') is-invalid @enderror" id="inputPaymentDate"
                        name="payment_date" required
                        data-parsley-required-message="Tanggal pembayaran wajib diisi." />
                    @error('payment_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputAmount" class="form-label">Nominal Pembayaran (Rp) <span class="text-danger">*</span></label>
                    <input value="{{ old('amount') }}" type="number" min="1"
    class="form-control @error('amount') is-invalid @enderror" id="inputAmount"
    name="amount" placeholder="0" required data-parsley-type="integer"
    data-parsley-required-message="Nominal pembayaran wajib diisi."
    data-parsley-type-message="Nominal pembayaran harus berupa angka bulat."
    data-parsley-min-message="Nominal pembayaran minimal Rp 1."
    data-parsley-range-message="Nominal harus minimal Rp 1 dan tidak boleh melebihi sisa tagihan." />
                    <div class="form-text" id="remainingInfo">Pilih pesanan untuk melihat sisa tagihan.</div>
                    @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputNotes" class="form-label">Catatan</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="inputNotes" name="notes"
                        rows="2" placeholder="Catatan pembayaran (opsional)">{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('payment.index') }}" class="btn btn-cancel">
                    <i class="fa-solid fa-xmark"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn btn-brand">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            $(function() {
                function formatRupiah(value) {
                    return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
                }

                function updateOrderInfo(prefillAmount) {
                    const $selected = $('#inputOrder').find(':selected');
                    const remaining = $selected.data('remaining');
                    const total = $selected.data('total');
                    const $amountInput = $('#inputAmount');

                    if (remaining !== undefined) {
                        $('#remainingInfo').text(
                            'Total Tagihan: ' + formatRupiah(total) + ' | Sisa Tagihan: ' + formatRupiah(remaining)
                        );
                        $amountInput.attr('max', remaining);

                        if (prefillAmount && ($amountInput.val() === '' || Number($amountInput.val()) === 0)) {
                            $amountInput.val(remaining);
                        }

                        if ($amountInput.val() !== '') {
                            $amountInput.parsley().validate();
                        }
                    } else {
                        $('#remainingInfo').text('Pilih pesanan untuk melihat sisa tagihan.');
                        $amountInput.removeAttr('max').removeAttr('data-parsley-max');
                    }
                }

                updateOrderInfo(false);

                $('#inputOrder').on('change', function() {
                    updateOrderInfo(true);
                });
            });
        </script>
    @endpush
</x-app>
