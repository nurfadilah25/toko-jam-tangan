<table class="table table-sm table-borderless mb-0 small">
    <tbody>
        <tr>
            <th class="text-muted fw-medium" style="width: 150px;">Nama Merek</th>
            <td style="width: 10px;">:</td>
            <td class="fw-bold">{{ $brand->name }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Slug</th>
            <td>:</td>
            <td class="fw-bold"><code>{{ $brand->slug }}</code></td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Status</th>
            <td>:</td>
            <td class="fw-bold">
                @if ($brand->is_active)
                    <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif</span>
                @else
                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Nonaktif</span>
                @endif
            </td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Deskripsi</th>
            <td>:</td>
            <td class="fw-bold">{{ $brand->description ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Dibuat Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $brand->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted fw-medium">Diperbarui Pada</th>
            <td>:</td>
            <td class="fw-bold">{{ $brand->updated_at?->translatedFormat('d F Y, H:i') ?? '-' }}</td>
        </tr>
    </tbody>
</table>
