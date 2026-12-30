<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <a href="{{ route('brand.create') }}" class="btn btn-brand mb-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah</span>
        </a>

        <div class="table-responsive">
            <table id="brandsTable" class="table table-bordered dash-table datatable align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th class="text-center no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($brands as $brand)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $brand->name }}</td>
                            <td><code>{{ $brand->slug }}</code></td>
                            <td>
                                @if ($brand->is_active)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="action-group">
                                    <button type="button" class="btn-action btn-action-detail" title="Detail"
                                        aria-label="Detail Merek" data-bs-toggle="modal" data-bs-target="#detailModal"
                                        data-url="{{ route('brand.show', $brand->id) }}" data-title="Detail Merek"
                                        data-size="md">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <a href="{{ route('brand.edit', $brand->id) }}" class="btn-action btn-action-edit"
                                        title="Ubah" aria-label="Ubah Merek">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <button type="button" class="btn-action btn-action-delete" title="Hapus"
                                        aria-label="Hapus Merek" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-url="{{ route('brand.destroy', $brand->id) }}">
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
