<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="brandForm" class="form dash-form" action="{{ route('brand.update', $brand->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="inputNama" class="form-label">Nama Merek <span class="text-danger">*</span></label>
                    <input value="{{ old('name', $brand->name) }}" type="text"
                        class="form-control @error('name') is-invalid @enderror" id="inputNama" name="name"
                        placeholder="Contoh: Casio" required
                        data-parsley-required-message="Nama merek wajib diisi." />
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputStatus" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select @error('is_active') is-invalid @enderror" id="inputStatus"
                        name="is_active" required data-parsley-required-message="Status wajib dipilih.">
                        <option value="1" @selected(old('is_active', (string) (int) $brand->is_active) == '1')>Aktif</option>
                        <option value="0" @selected(old('is_active', (string) (int) $brand->is_active) == '0')>Nonaktif</option>
                    </select>
                    @error('is_active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="inputDeskripsi" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="inputDeskripsi"
                        name="description" rows="3" placeholder="Masukkan deskripsi singkat merek (opsional)">{{ old('description', $brand->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('brand.index') }}" class="btn btn-cancel">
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
