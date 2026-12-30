<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="productForm" class="form dash-form" action="{{ route('product.update', $product->id) }}"
            method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label for="inputSku" class="form-label">SKU <span class="text-danger">*</span></label>
                    <input value="{{ old('sku', $product->sku) }}" type="text"
                        class="form-control @error('sku') is-invalid @enderror" id="inputSku" name="sku"
                        placeholder="Contoh: CAS-GA2100-01" required
                        data-parsley-required-message="SKU wajib diisi." />
                    @error('sku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label for="inputNama" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                    <input value="{{ old('name', $product->name) }}" type="text"
                        class="form-control @error('name') is-invalid @enderror" id="inputNama" name="name"
                        placeholder="Contoh: Casio G-Shock GA-2100" required
                        data-parsley-required-message="Nama produk wajib diisi." />
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputBrand" class="form-label">Merek <span class="text-danger">*</span></label>
                    <select class="form-select select2-default @error('brand_id') is-invalid @enderror" id="inputBrand"
                        name="brand_id" required data-parsley-required-message="Merek wajib dipilih."
                        data-parsley-errors-container="#brandError">
                        <option value="">-- Pilih Merek --</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                    <div id="brandError"></div>
                    @error('brand_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputCategory" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select select2-default @error('category_id') is-invalid @enderror"
                        id="inputCategory" name="category_id" required
                        data-parsley-required-message="Kategori wajib dipilih."
                        data-parsley-errors-container="#categoryError">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <div id="categoryError"></div>
                    @error('category_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputStatus" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select @error('is_active') is-invalid @enderror" id="inputStatus"
                        name="is_active" required data-parsley-required-message="Status wajib dipilih.">
                        <option value="1" @selected(old('is_active', (string) (int) $product->is_active) == '1')>Aktif</option>
                        <option value="0" @selected(old('is_active', (string) (int) $product->is_active) == '0')>Nonaktif</option>
                    </select>
                    @error('is_active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputHargaBeli" class="form-label">Harga Beli (Rp) <span
                            class="text-danger">*</span></label>
                    <input value="{{ old('purchase_price', $product->purchase_price) }}" type="number" min="0"
                        class="form-control @error('purchase_price') is-invalid @enderror" id="inputHargaBeli"
                        name="purchase_price" placeholder="0" required data-parsley-type="integer"
                        data-parsley-min="0" data-parsley-required-message="Harga beli wajib diisi."
                        data-parsley-min-message="Harga beli tidak boleh kurang dari 0." />
                    @error('purchase_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputHargaJual" class="form-label">Harga Jual (Rp) <span
                            class="text-danger">*</span></label>
                    <input value="{{ old('selling_price', $product->selling_price) }}" type="number" min="0"
                        class="form-control @error('selling_price') is-invalid @enderror" id="inputHargaJual"
                        name="selling_price" placeholder="0" required data-parsley-type="integer"
                        data-parsley-min="0" data-parsley-required-message="Harga jual wajib diisi."
                        data-parsley-min-message="Harga jual tidak boleh kurang dari 0." />
                    @error('selling_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputStok" class="form-label">Stok <span class="text-danger">*</span></label>
                    <input value="{{ old('stock', $product->stock) }}" type="number" min="0"
                        class="form-control @error('stock') is-invalid @enderror" id="inputStok" name="stock"
                        required data-parsley-type="integer" data-parsley-min="0"
                        data-parsley-required-message="Stok wajib diisi."
                        data-parsley-min-message="Stok tidak boleh bernilai minus." />
                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputMinStok" class="form-label">Stok Minimum <span
                            class="text-danger">*</span></label>
                    <input value="{{ old('min_stock', $product->min_stock) }}" type="number" min="0"
                        class="form-control @error('min_stock') is-invalid @enderror" id="inputMinStok"
                        name="min_stock" required data-parsley-type="integer" data-parsley-min="0"
                        data-parsley-required-message="Stok minimum wajib diisi."
                        data-parsley-min-message="Stok minimum tidak boleh bernilai minus." />
                    @error('min_stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputDeskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="inputDeskripsi"
                        name="description" rows="4" placeholder="Masukkan deskripsi produk (opsional)">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="upload" class="form-label">Gambar Produk</label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" id="upload"
                        name="image" accept="image/*" />
                    <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 1MB.</div>
                    @error('image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <img id="preview"
                        src="{{ $product->image ? asset('storage/' . $product->image) : asset('img/noprofil.png') }}"
                        alt="Preview Gambar Produk" class="rounded w-50 border mt-2" />
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('product.index') }}" class="btn btn-cancel">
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
</x-app>
