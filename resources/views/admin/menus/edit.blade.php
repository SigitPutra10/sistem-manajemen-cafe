@extends('layouts.app')

@section('title', 'Edit Menu — CaféNusa.')
@section('header', 'Edit Menu')
@section('subheader', 'Perbarui detail informasi, harga, stok, atau foto produk menu.')

@section('header_action')
    <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary rounded-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
@endsection

@section('content')
    <div class="card-cafe p-4">
        <form action="{{ route('admin.menus.update', $menu) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label small fw-semibold text-muted">Nama Menu</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $menu->name) }}"
                    class="form-control rounded-3 @error('name') is-invalid @enderror"
                    required
                >
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="category_id" class="form-label small fw-semibold text-muted">Kategori</label>
                <select
                    id="category_id"
                    name="category_id"
                    class="form-select rounded-3 @error('category_id') is-invalid @enderror"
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
                    <label for="price" class="form-label small fw-semibold text-muted">Harga (Rp)</label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        value="{{ old('price', $menu->price) }}"
                        min="0"
                        step="100"
                        class="form-control rounded-3 @error('price') is-invalid @enderror"
                        required
                    >
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="stock" class="form-label small fw-semibold text-muted">Stok</label>
                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        value="{{ old('stock', $menu->stock) }}"
                        min="0"
                        class="form-control rounded-3 @error('stock') is-invalid @enderror"
                        required
                    >
                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label small fw-semibold text-muted">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="form-control rounded-3 @error('description') is-invalid @enderror"
                >{{ old('description', $menu->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="image" class="form-label small fw-semibold text-muted">Ganti Foto Menu (opsional, maks. 2MB)</label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpg,image/jpeg,image/png,image/webp"
                    class="form-control rounded-3 @error('image') is-invalid @enderror"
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
                                class="rounded-3 border"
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
                            class="rounded-3 border d-none"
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
                <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary rounded-3">Kembali</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
tinymce.init({
    selector: '#description',
    license_key: 'gpl',
    height: 220,
    menubar: false,
    statusbar: false, // <-- tambahkan baris ini untuk menghilangkan bilah "p" di bawah
    plugins: 'lists link',
    toolbar: 'undo redo | bold italic underline | bullist numlist | removeformat',
    branding: false,
    promotion: false,
    setup: function (editor) {
        editor.on('change', function () {
            editor.save();
        });
    }
});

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
@endpush