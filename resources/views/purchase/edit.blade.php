<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }} — <code>{{ $purchase->purchase_code }}</code>
    </div>

    <div class="dash-card">
        <form id="purchaseForm" class="form dash-form" action="{{ route('purchase.update', $purchase->id) }}"
            method="post">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-5">
                    <label for="inputSupplier" class="form-label">Pemasok <span class="text-danger">*</span></label>
                    <select class="form-select select2-default @error('supplier_id') is-invalid @enderror"
                        id="inputSupplier" name="supplier_id" required
                        data-parsley-required-message="Pemasok wajib dipilih."
                        data-parsley-errors-container="#supplierError">
                        <option value="">-- Pilih Pemasok --</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}"
                                @selected(old('supplier_id', $purchase->supplier_id) == $supplier->id)>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                    <div id="supplierError"></div>
                    @error('supplier_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputDate" class="form-label">Tanggal Pembelian <span class="text-danger">*</span></label>
                    <input value="{{ old('purchase_date', $purchase->purchase_date?->format('Y-m-d')) }}" type="date"
                        class="form-control @error('purchase_date') is-invalid @enderror" id="inputDate"
                        name="purchase_date" required
                        data-parsley-required-message="Tanggal pembelian wajib diisi." />
                    @error('purchase_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputStatus" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="inputStatus"
                        name="status" required data-parsley-required-message="Status pembelian wajib dipilih.">
                        <option value="draft" @selected(old('status', $purchase->status) === 'draft')>Draft (Belum Menambah Stok)</option>
                        <option value="selesai" @selected(old('status', $purchase->status) === 'selesai')>Selesai (Langsung Tambah Stok)</option>
                        <option value="dibatalkan" @selected(old('status', $purchase->status) === 'dibatalkan')>Dibatalkan</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="inputNotes" class="form-label">Catatan</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="inputNotes" name="notes"
                        rows="2" placeholder="Catatan pembelian (opsional)">{{ old('notes', $purchase->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-semibold mb-0">Daftar Item Produk <span class="text-danger">*</span></label>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn">
                            <i class="fa-solid fa-plus"></i>
                            <span>Tambah Item</span>
                        </button>
                    </div>

                    @error('items')
                        <div class="alert alert-danger py-2 small">{{ $message }}</div>
                    @enderror

                    @php
                        $defaultItems = $purchase->items
                            ->map(fn ($item) => [
                                'product_id' => $item->product_id,
                                'qty' => $item->qty,
                                'unit_price' => $item->unit_price,
                            ])
                            ->toArray();
                        $oldItems = old('items', $defaultItems ?: [['product_id' => '', 'qty' => 1, 'unit_price' => '']]);
                    @endphp

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0" id="itemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="min-width: 240px;">Produk</th>
                                    <th style="width: 120px;">Qty</th>
                                    <th style="width: 180px;">Harga Satuan (Rp)</th>
                                    <th style="width: 170px;">Subtotal</th>
                                    <th style="width: 60px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody">
                                @foreach ($oldItems as $index => $item)
                                    <tr class="item-row">
                                        <td>
                                            <select name="items[{{ $index }}][product_id]"
                                                class="form-select select2-item @error("items.{$index}.product_id") is-invalid @enderror"
                                                required data-parsley-required-message="Produk wajib dipilih.">
                                                <option value="">-- Pilih Produk --</option>
                                                @foreach ($products as $product)
                                                    <option value="{{ $product->id }}"
                                                        data-price="{{ $product->purchase_price }}"
                                                        @selected(($item['product_id'] ?? '') == $product->id)>
                                                        {{ $product->sku }} - {{ $product->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error("items.{$index}.product_id")
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $index }}][qty]"
                                                value="{{ $item['qty'] ?? 1 }}" min="1"
                                                class="form-control item-qty @error("items.{$index}.qty") is-invalid @enderror"
                                                required data-parsley-type="integer" data-parsley-min="1"
                                                data-parsley-required-message="Qty wajib diisi." />
                                            @error("items.{$index}.qty")
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $index }}][unit_price]"
                                                value="{{ $item['unit_price'] ?? '' }}" min="0"
                                                class="form-control item-price @error("items.{$index}.unit_price") is-invalid @enderror"
                                                placeholder="0" required data-parsley-type="integer" data-parsley-min="0"
                                                data-parsley-required-message="Harga wajib diisi." />
                                            @error("items.{$index}.unit_price")
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </td>
                                        <td class="text-nowrap fw-semibold item-subtotal">Rp 0</td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-outline-danger remove-item-btn"
                                                title="Hapus Baris">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total Pembelian</th>
                                    <th colspan="2" class="text-nowrap text-primary" id="grandTotal">Rp 0</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('purchase.index') }}" class="btn btn-cancel">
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

    <template id="itemRowTemplate">
        <tr class="item-row">
            <td>
                <select name="items[__INDEX__][product_id]" class="form-select select2-item" required
                    data-parsley-required-message="Produk wajib dipilih.">
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->purchase_price }}">
                            {{ $product->sku }} - {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="items[__INDEX__][qty]" value="1" min="1"
                    class="form-control item-qty" required data-parsley-type="integer" data-parsley-min="1"
                    data-parsley-required-message="Qty wajib diisi." />
            </td>
            <td>
                <input type="number" name="items[__INDEX__][unit_price]" value="" min="0"
                    class="form-control item-price" placeholder="0" required data-parsley-type="integer"
                    data-parsley-min="0" data-parsley-required-message="Harga wajib diisi." />
            </td>
            <td class="text-nowrap fw-semibold item-subtotal">Rp 0</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger remove-item-btn" title="Hapus Baris">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </td>
        </tr>
    </template>

    @push('scripts')
        <script>
            $(function() {
                let rowIndex = {{ count($oldItems) }};

                function formatRupiah(value) {
                    return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
                }

                function initSelect2(context) {
                    $(context).find('.select2-item').select2({
                        theme: 'bootstrap-5',
                        width: '100%'
                    });
                }

                function recalculateTotals() {
                    let grandTotal = 0;

                    $('#itemsBody .item-row').each(function() {
                        const qty = parseInt($(this).find('.item-qty').val(), 10) || 0;
                        const price = parseInt($(this).find('.item-price').val(), 10) || 0;
                        const subtotal = qty * price;
                        grandTotal += subtotal;
                        $(this).find('.item-subtotal').text(formatRupiah(subtotal));
                    });

                    $('#grandTotal').text(formatRupiah(grandTotal));
                }

                initSelect2(document);
                recalculateTotals();

                $('#addItemBtn').on('click', function() {
                    const html = $('#itemRowTemplate').html().replace(/__INDEX__/g, rowIndex++);
                    const $row = $(html);
                    $('#itemsBody').append($row);
                    initSelect2($row);
                    recalculateTotals();
                });

                $(document).on('click', '.remove-item-btn', function() {
                    if ($('#itemsBody .item-row').length <= 1) {
                        Swal.fire({
                            title: 'Perhatian',
                            text: 'Minimal harus terdapat 1 item produk.',
                            icon: 'warning'
                        });
                        return;
                    }

                    $(this).closest('.item-row').remove();
                    recalculateTotals();
                });

                $(document).on('change', '.select2-item', function() {
                    const $row = $(this).closest('.item-row');
                    const price = $(this).find(':selected').data('price');
                    const $priceInput = $row.find('.item-price');

                    if (price !== undefined && ($priceInput.val() === '' || Number($priceInput.val()) === 0)) {
                        $priceInput.val(price);
                    }

                    recalculateTotals();
                });

                $(document).on('input', '.item-qty, .item-price', function() {
                    recalculateTotals();
                });
            });
        </script>
    @endpush
</x-app>
