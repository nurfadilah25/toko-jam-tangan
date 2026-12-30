<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="supplierForm" class="form dash-form" action="{{ route('supplier.update', $supplier->id) }}"
            method="post">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="inputNama" class="form-label">Nama Pemasok <span class="text-danger">*</span></label>
                    <input value="{{ old('name', $supplier->name) }}" type="text"
                        class="form-control @error('name') is-invalid @enderror" id="inputNama" name="name"
                        placeholder="Contoh: PT Horologi Nusantara" required
                        data-parsley-required-message="Nama pemasok wajib diisi." />
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputKontak" class="form-label">Kontak Person</label>
                    <input value="{{ old('contact_person', $supplier->contact_person) }}" type="text"
                        class="form-control @error('contact_person') is-invalid @enderror" id="inputKontak"
                        name="contact_person" placeholder="Nama PIC / sales (opsional)" />
                    @error('contact_person')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputTelepon" class="form-label">Telepon <span class="text-danger">*</span></label>
                    <input value="{{ old('phone', $supplier->phone) }}" type="text"
                        class="form-control @error('phone') is-invalid @enderror" id="inputTelepon" name="phone"
                        placeholder="Contoh: 021-5550123 atau 0812-3456-7890" required
                        data-parsley-required-message="Nomor telepon wajib diisi." />
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="inputEmail" class="form-label">Email</label>
                    <input value="{{ old('email', $supplier->email) }}" type="email"
                        class="form-control @error('email') is-invalid @enderror" id="inputEmail" name="email"
                        placeholder="sales@pemasok.co.id (opsional)" data-parsley-type="email"
                        data-parsley-type-message="Format email tidak valid." />
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="inputAlamat" class="form-label">Alamat</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" id="inputAlamat" name="address"
                        rows="3" placeholder="Masukkan alamat lengkap pemasok (opsional)">{{ old('address', $supplier->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('supplier.index') }}" class="btn btn-cancel">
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
