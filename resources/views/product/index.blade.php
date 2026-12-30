<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
            <a href="{{ route('product.create') }}" class="btn btn-brand">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah</span>
            </a>

            <form action="{{ route('product.index') }}" method="get" class="row g-2 align-items-end flex-grow-1 justify-content-end">
                <div class="col-md-3">
                    <label for="filterBrand" class="form-label small mb-1">Merek</label>
                    <select name="brand_id" id="filterBrand" class="form-select form-select-sm select2-default">
                        <option value="">Semua Merek</option>
                        @foreach ($brands as $brand)
                            <option value="{{ $brand->id }}" @selected($brandId == $brand->id)>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="filterCategory" class="form-label small mb-1">Kategori</label>
                    <select name="category_id" id="filterCategory" class="form-select form-select-sm select2-default">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($categoryId == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="filterSearch" class="form-label small mb-1">Kata Kunci</label>
                    <input type="text" name="q" id="filterSearch" class="form-control form-control-sm"
                        value="{{ $search }}" placeholder="Nama produk atau SKU..." />
                </div>

                <div class="col-auto d-flex gap-1">
                    <button type="submit" class="btn btn-brand btn-sm">
                        <i class="fa-solid fa-filter"></i>
                        <span>Filter</span>
                    </button>
                    @if ($brandId || $categoryId || $search !== '')
                        <a href="{{ route('product.index') }}" class="btn btn-light border btn-sm">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Reset</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table id="productsTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Merek</th>
                        <th>Kategori</th>
                        <th>Harga Jual</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><code>{{ $product->sku }}</code></td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->brand?->name ?? '-' }}</td>
                            <td>{{ $product->category?->name ?? '-' }}</td>
                            <td class="text-nowrap">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                            <td class="text-nowrap">
                                <span class="fw-semibold">{{ $product->stock }}</span>
                                @if ($product->stock <= $product->min_stock)
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle ms-1">
                                        Stok Menipis
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if ($product->is_active)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Produk" data-bs-toggle="modal" data-bs-target="#detailModal"
                                        data-url="{{ route('product.show', $product->id) }}"
                                        data-title="Detail Produk" data-size="lg">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <a href="{{ route('product.edit', $product->id) }}"
                                        class="btn-action btn-action-edit" title="Ubah" aria-label="Ubah Produk">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                        aria-label="Hapus Produk" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-url="{{ route('product.destroy', $product->id) }}">
                                        <i class="fa-solid fa-trash-can"></i>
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
