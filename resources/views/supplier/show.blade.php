<table class="table table-sm table-borderless mb-0 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 150px;">Nama Pemasok</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold">{{ $supplier->name }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Kontak Person</th>
            <td>:</td>
            <td class="fw-bold">{{ $supplier->contact_person ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Telepon</th>
            <td>:</td>
            <td class="fw-bold">{{ $supplier->phone }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Email</th>
            <td>:</td>
            <td class="fw-bold">{{ $supplier->email ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Alamat</th>
            <td>:</td>
            <td class="fw-bold">{{ $supplier->address ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dibuat Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $supplier->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Diperbarui Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $supplier->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
    </tbody>
</table>
