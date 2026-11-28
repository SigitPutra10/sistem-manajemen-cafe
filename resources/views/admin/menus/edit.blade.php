<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-cafe {
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid #ececec;
        }
        .btn-cafe {
            background-color: #6f4e37;
            color: #fff;
            border: none;
        }
        .btn-cafe:hover {
            background-color: #573c28;
            color: #fff;
        }
    </style>
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Edit Menu</h4>
        <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    <div class="card card-cafe p-4">
        <form action="{{ route('admin.menus.update', $menu) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Nama Menu</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $menu->name) }}"
                    class="form-control @error('name') is-invalid @enderror"
                    required
                >
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select
                    id="category_id"
                    name="category_id"
                    class="form-select @error('category_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $menu->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label">Harga (Rp)</label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        value="{{ old('price', $menu->price) }}"
                        min="0"
                        step="100"
                        class="form-control @error('price') is-invalid @enderror"
                        required
                    >
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="stock" class="form-label">Stok</label>
                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        value="{{ old('stock', $menu->stock) }}"
                        min="0"
                        class="form-control @error('stock') is-invalid @enderror"
                        required
                    >
                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="form-control @error('description') is-invalid @enderror"
                >{{ old('description', $menu->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Ganti Foto Menu (opsional, maks. 2MB)</label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpg,image/jpeg,image/png,image/webp"
                    class="form-control @error('image') is-invalid @enderror"
                    onchange="previewEditImage(event)"
                >
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <div class="d-flex gap-3 mt-2">
                    @if ($menu->image)
                        <div>
                            <div class="small text-muted mb-1">Foto Saat Ini</div>
                            <img
                                src="{{ asset('storage/' . $menu->image) }}"
                                alt="{{ $menu->name }}"
                                class="rounded"
                                style="width: 120px; height: 120px; object-fit: cover;"
                            >
                        </div>
                    @endif
                    <div>
                        <div id="editPreviewLabel" class="small text-muted mb-1 d-none">Preview Foto Baru</div>
                        <img
                            id="editImagePreview"
                            src="#"
                            alt="Preview Foto Baru"
                            class="rounded d-none"
                            style="width: 120px; height: 120px; object-fit: cover;"
                        >
                    </div>
                </div>
            </div>

            <div class="form-check mb-4">
                <input
                    type="checkbox"
                    id="is_available"
                    name="is_available"
                    value="1"
                    class="form-check-input"
                    @checked(old('is_available', $menu->is_available))
                >
                <label for="is_available" class="form-check-label">Menu tersedia / aktif</label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-cafe">Update Menu</button>
                <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>

<script>
function previewEditImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('editImagePreview');
    const label = document.getElementById('editPreviewLabel');
    if (!file) {
        preview.src = '#';
        preview.classList.add('d-none');
        label.classList.add('d-none');
        return;
    }
    preview.src = URL.createObjectURL(file);
    preview.classList.remove('d-none');
    label.classList.remove('d-none');
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>